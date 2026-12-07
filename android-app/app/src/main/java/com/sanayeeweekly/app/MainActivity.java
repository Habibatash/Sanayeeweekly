package com.sanayeeweekly.app;

import android.app.Activity;
import android.app.DownloadManager;
import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.drawable.GradientDrawable;
import android.net.Uri;
import android.os.Bundle;
import android.os.Environment;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.webkit.CookieManager;
import android.webkit.DownloadListener;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.webkit.URLUtil;
import android.widget.FrameLayout;
import android.widget.HorizontalScrollView;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

public class MainActivity extends Activity {
    private WebView webView;
    private ProgressBar progress;
    private ValueCallback<Uri[]> fileCallback;
    private static final int FILE_REQUEST = 4102;

    private String siteRoot() {
        return BuildConfig.SITE_URL.replaceAll("/+$", "");
    }

    @Override public void onCreate(Bundle state) {
        super.onCreate(state);
        getWindow().setStatusBarColor(Color.rgb(8, 42, 62));
        getWindow().setNavigationBarColor(Color.rgb(8, 42, 62));

        LinearLayout root = new LinearLayout(this);
        root.setOrientation(LinearLayout.VERTICAL);
        root.setBackgroundColor(Color.WHITE);

        LinearLayout heading = new LinearLayout(this);
        heading.setOrientation(LinearLayout.VERTICAL);
        heading.setPadding(dp(16), dp(10), dp(16), dp(9));
        heading.setBackgroundColor(Color.rgb(8, 42, 62));

        TextView title = new TextView(this);
        title.setText("Sanayeeweekly — د مدیر اپ");
        title.setTextColor(Color.WHITE);
        title.setTextSize(17);
        title.setGravity(Gravity.RIGHT);
        title.setTextDirection(View.TEXT_DIRECTION_RTL);
        title.setTypeface(null, android.graphics.Typeface.BOLD);
        heading.addView(title, new LinearLayout.LayoutParams(-1, -2));

        TextView subtitle = new TextView(this);
        subtitle.setText("د WordPress د کارن‌نوم او پټنوم له لارې ننوتل");
        subtitle.setTextColor(Color.rgb(205, 225, 235));
        subtitle.setTextSize(11);
        subtitle.setGravity(Gravity.RIGHT);
        subtitle.setTextDirection(View.TEXT_DIRECTION_RTL);
        LinearLayout.LayoutParams subtitleParams = new LinearLayout.LayoutParams(-1, -2);
        subtitleParams.topMargin = dp(3);
        heading.addView(subtitle, subtitleParams);
        root.addView(heading, new LinearLayout.LayoutParams(-1, -2));

        HorizontalScrollView navScroll = new HorizontalScrollView(this);
        navScroll.setHorizontalScrollBarEnabled(false);
        navScroll.setFillViewport(false);
        navScroll.setBackgroundColor(Color.rgb(238, 246, 248));
        navScroll.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        LinearLayout nav = new LinearLayout(this);
        nav.setOrientation(LinearLayout.HORIZONTAL);
        nav.setGravity(Gravity.CENTER_VERTICAL);
        nav.setPadding(dp(8), dp(7), dp(8), dp(7));
        nav.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        addAdminButton(nav, "ډشبورډ", "/wp-admin/admin.php?page=sanayeeweekly-admin-app");
        addAdminButton(nav, "نوی خبر", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=publish");
        addAdminButton(nav, "ټول خبرونه", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=posts");
        addAdminButton(nav, "رسنۍ / PDF", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=media");
        addAdminButton(nav, "پاڼې", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=pages");
        addAdminButton(nav, "کټګورۍ", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=categories");
        addAdminButton(nav, "مېنو", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=menus");
        addAdminButton(nav, "کارنان", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=users");
        navScroll.addView(nav);
        root.addView(navScroll, new LinearLayout.LayoutParams(-1, -2));

        progress = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progress.setMax(100);
        root.addView(progress, new LinearLayout.LayoutParams(-1, dp(3)));

        webView = new WebView(this);
        root.addView(webView, new LinearLayout.LayoutParams(-1, 0, 1f));
        setContentView(root);

        WebSettings settings = webView.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setDomStorageEnabled(true);
        settings.setLoadsImagesAutomatically(true);
        settings.setAllowFileAccess(false);
        settings.setAllowContentAccess(true);
        settings.setMixedContentMode(WebSettings.MIXED_CONTENT_NEVER_ALLOW);
        settings.setSupportMultipleWindows(false);

        CookieManager.getInstance().setAcceptCookie(true);
        CookieManager.getInstance().setAcceptThirdPartyCookies(webView, false);

        webView.setWebViewClient(new WebViewClient() {
            @Override public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                return openExternalIfNeeded(request.getUrl());
            }

            @Override public boolean shouldOverrideUrlLoading(WebView view, String url) {
                return openExternalIfNeeded(Uri.parse(url));
            }

            @Override public void onReceivedError(WebView view, android.webkit.WebResourceRequest request,
                    android.webkit.WebResourceError error) {
                if (request.isForMainFrame()) {
                    Toast.makeText(MainActivity.this, "پاڼه نه پرانیستل کېږي. انټرنېټ وګورئ او بیا هڅه وکړئ.", Toast.LENGTH_LONG).show();
                }
            }
        });

        webView.setWebChromeClient(new WebChromeClient() {
            @Override public void onProgressChanged(WebView view, int value) {
                progress.setProgress(value);
                progress.setVisibility(value >= 100 ? View.GONE : View.VISIBLE);
            }

            @Override public boolean onShowFileChooser(WebView view,
                    ValueCallback<Uri[]> callback, FileChooserParams params) {
                if (fileCallback != null) fileCallback.onReceiveValue(null);
                fileCallback = callback;
                Intent intent = buildFilePickerIntent(params);
                try {
                    startActivityForResult(Intent.createChooser(intent, "فایل وټاکئ"), FILE_REQUEST);
                } catch (ActivityNotFoundException e) {
                    fileCallback = null;
                    Toast.makeText(MainActivity.this, "د فایل ټاکلو اپ نشته.", Toast.LENGTH_SHORT).show();
                    return false;
                }
                return true;
            }
        });

        webView.setDownloadListener((url, userAgent, disposition, mimeType, contentLength) -> {
            downloadFile(url, userAgent, disposition, mimeType);
        });

        // The app always opens the WordPress administration area, not the public news homepage.
        if (state != null && webView.restoreState(state) != null) {
            // Keep the current admin screen after an orientation or process recreation.
        } else {
            webView.loadUrl(siteRoot() + "/wp-admin/admin.php?page=sanayeeweekly-admin-app");
        }
    }

    private Intent buildFilePickerIntent(WebChromeClient.FileChooserParams params) {
        Intent intent = new Intent(Intent.ACTION_GET_CONTENT);
        intent.addCategory(Intent.CATEGORY_OPENABLE);
        intent.setType("*/*");
        if (params == null) return intent;
        String[] accepts = params.getAcceptTypes();
        java.util.ArrayList<String> mimeTypes = new java.util.ArrayList<>();
        if (accepts != null) {
            for (String group : accepts) {
                if (group == null) continue;
                for (String raw : group.split(",")) {
                    String value = raw.trim().toLowerCase(java.util.Locale.ROOT);
                    if (value.isEmpty()) continue;
                    String mime = value.contains("/") ? value : mimeFromExtension(value);
                    if (mime != null && !mimeTypes.contains(mime)) mimeTypes.add(mime);
                }
            }
        }
        if (mimeTypes.size() == 1) intent.setType(mimeTypes.get(0));
        else if (!mimeTypes.isEmpty()) {
            intent.setType("*/*");
            intent.putExtra(Intent.EXTRA_MIME_TYPES, mimeTypes.toArray(new String[0]));
        }
        intent.putExtra(Intent.EXTRA_ALLOW_MULTIPLE,
                params.getMode() == WebChromeClient.FileChooserParams.MODE_OPEN_MULTIPLE);
        return intent;
    }

    private String mimeFromExtension(String ext) {
        switch (ext) {
            case ".jpg": case ".jpeg": return "image/jpeg";
            case ".png": return "image/png";
            case ".webp": return "image/webp";
            case ".gif": return "image/gif";
            case ".mp4": return "video/mp4";
            case ".webm": return "video/webm";
            case ".mov": return "video/quicktime";
            case ".mp3": return "audio/mpeg";
            case ".m4a": return "audio/mp4";
            case ".wav": return "audio/wav";
            case ".ogg": return "audio/ogg";
            case ".pdf": return "application/pdf";
            case ".doc": return "application/msword";
            case ".docx": return "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
            case ".xls": return "application/vnd.ms-excel";
            case ".xlsx": return "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
            case ".ppt": return "application/vnd.ms-powerpoint";
            case ".pptx": return "application/vnd.openxmlformats-officedocument.presentationml.presentation";
            case ".csv": return "text/csv";
            case ".txt": return "text/plain";
            case ".zip": return "application/zip";
            default: return null;
        }
    }

    private void addAdminButton(LinearLayout nav, String label, String path) {
        TextView button = new TextView(this);
        button.setText(label);
        button.setTextColor(Color.rgb(8, 55, 72));
        button.setTextSize(12);
        button.setTypeface(null, android.graphics.Typeface.BOLD);
        button.setGravity(Gravity.CENTER);
        button.setPadding(dp(14), dp(9), dp(14), dp(9));
        button.setBackground(rounded(Color.WHITE, dp(18), Color.rgb(210, 226, 231)));
        button.setClickable(true);
        button.setFocusable(true);
        button.setOnClickListener(v -> {
            if (webView != null) webView.loadUrl(siteRoot() + path);
        });
        LinearLayout.LayoutParams params = new LinearLayout.LayoutParams(-2, -2);
        params.leftMargin = dp(5);
        params.rightMargin = dp(5);
        nav.addView(button, params);
    }

    private GradientDrawable rounded(int color, int radius, int strokeColor) {
        GradientDrawable drawable = new GradientDrawable();
        drawable.setColor(color);
        drawable.setCornerRadius(radius);
        drawable.setStroke(dp(1), strokeColor);
        return drawable;
    }

    private boolean openExternalIfNeeded(Uri uri) {
        String scheme = uri.getScheme() == null ? "" : uri.getScheme().toLowerCase(java.util.Locale.ROOT);
        // Keep all normal web links (including media/CDN redirects) inside the app WebView.
        // Opening them in an external app was the cause of the "no app to open link" message.
        if ("https".equals(scheme)) return false;
        if ("http".equals(scheme)) {
            Uri secure = uri.buildUpon().scheme("https").build();
            webView.loadUrl(secure.toString());
            return true;
        }

        try {
            if ("tel".equals(scheme)) {
                startActivity(new Intent(Intent.ACTION_DIAL, uri));
            } else if ("mailto".equals(scheme)) {
                startActivity(new Intent(Intent.ACTION_SENDTO, uri));
            } else {
                startActivity(new Intent(Intent.ACTION_VIEW, uri));
            }
        } catch (ActivityNotFoundException e) {
            Toast.makeText(this, "د دې ځانګړي لینک لپاره اپ نه شته.", Toast.LENGTH_SHORT).show();
        }
        return true;
    }

    private void downloadFile(String url, String userAgent, String contentDisposition, String mimeType) {
        try {
            DownloadManager manager = (DownloadManager) getSystemService(DOWNLOAD_SERVICE);
            if (manager == null) throw new IllegalStateException("Download service unavailable");
            DownloadManager.Request request = new DownloadManager.Request(Uri.parse(url));
            request.setTitle(URLUtil.guessFileName(url, contentDisposition, mimeType));
            request.setDescription("Sanayeeweekly — د فایل ښکته کول");
            request.setNotificationVisibility(DownloadManager.Request.VISIBILITY_VISIBLE_NOTIFY_COMPLETED);
            request.setAllowedOverMetered(true);
            request.setAllowedOverRoaming(true);
            if (mimeType != null && !mimeType.isEmpty()) request.setMimeType(mimeType);
            if (userAgent != null && !userAgent.isEmpty()) request.addRequestHeader("User-Agent", userAgent);
            String cookie = CookieManager.getInstance().getCookie(url);
            if (cookie != null && !cookie.isEmpty()) request.addRequestHeader("Cookie", cookie);
            request.setDestinationInExternalPublicDir(Environment.DIRECTORY_DOWNLOADS,
                    URLUtil.guessFileName(url, contentDisposition, mimeType));
            manager.enqueue(request);
            Toast.makeText(this, "فایل ښکته کېږي؛ د موبایل په Downloads کې به یې ومومئ.", Toast.LENGTH_LONG).show();
        } catch (Exception e) {
            Toast.makeText(this, "فایل ښکته نه شو. لینک بیا پرانیزئ.", Toast.LENGTH_LONG).show();
        }
    }

    private int dp(int n) {
        return (int) (n * getResources().getDisplayMetrics().density);
    }

    @Override protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode == FILE_REQUEST && fileCallback != null) {
            Uri[] result = null;
            if (resultCode == Activity.RESULT_OK && data != null) {
                if (data.getClipData() != null) {
                    int count = data.getClipData().getItemCount();
                    result = new Uri[count];
                    for (int i = 0; i < count; i++) result[i] = data.getClipData().getItemAt(i).getUri();
                } else if (data.getData() != null) {
                    result = new Uri[]{data.getData()};
                }
            }
            fileCallback.onReceiveValue(result);
            fileCallback = null;
        }
    }

    @Override protected void onSaveInstanceState(Bundle out) {
        super.onSaveInstanceState(out);
        if (webView != null) webView.saveState(out);
    }

    @Override public void onBackPressed() {
        if (webView != null && webView.canGoBack()) webView.goBack();
        else super.onBackPressed();
    }

    @Override protected void onDestroy() {
        if (fileCallback != null) {
            fileCallback.onReceiveValue(null);
            fileCallback = null;
        }
        if (webView != null) {
            webView.stopLoading();
            webView.destroy();
        }
        super.onDestroy();
    }
}
