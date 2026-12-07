package com.sanayeeweekly.app;

import android.app.Activity;
import android.animation.Animator;
import android.animation.AnimatorListenerAdapter;
import android.animation.AnimatorSet;
import android.animation.ObjectAnimator;
import android.app.DownloadManager;
import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.drawable.GradientDrawable;
import android.net.Uri;
import android.os.Bundle;
import android.os.Build;
import android.view.WindowInsets;
import android.os.Environment;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.view.animation.AccelerateDecelerateInterpolator;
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
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

public class MainActivity extends Activity {
    private WebView webView;
    private ProgressBar progress;
    private ValueCallback<Uri[]> fileCallback;
    private static final int FILE_REQUEST = 4102;
    private long lastBackPress = 0L;
    private View welcomeRing;
    private ImageView welcomeLogo;
    private TextView welcomeTitle;
    private TextView welcomeCaption;

    private String siteRoot() {
        return BuildConfig.SITE_URL.replaceAll("/+$", "");
    }

    @Override public void onCreate(Bundle state) {
        super.onCreate(state);
        if (Build.VERSION.SDK_INT >= 30) getWindow().setDecorFitsSystemWindows(false);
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
        title.setText("سنایي اونیز — د مدیر اپ");
        title.setTextColor(Color.WHITE);
        title.setTextSize(17);
        title.setGravity(Gravity.RIGHT);
        title.setTextDirection(View.TEXT_DIRECTION_RTL);
        title.setTypeface(null, android.graphics.Typeface.BOLD);
        heading.addView(title, new LinearLayout.LayoutParams(-1, -2));

        TextView subtitle = new TextView(this);
        subtitle.setText("د خپل حساب له لارې د خپرونو مدیریت");
        subtitle.setTextColor(Color.rgb(205, 225, 235));
        subtitle.setTextSize(11);
        subtitle.setGravity(Gravity.RIGHT);
        subtitle.setTextDirection(View.TEXT_DIRECTION_RTL);
        LinearLayout.LayoutParams subtitleParams = new LinearLayout.LayoutParams(-1, -2);
        subtitleParams.topMargin = dp(3);
        heading.addView(subtitle, subtitleParams);
        root.addView(heading, new LinearLayout.LayoutParams(-1, -2));

        LinearLayout nav = new LinearLayout(this);
        nav.setOrientation(LinearLayout.VERTICAL);
        nav.setPadding(dp(5), dp(6), dp(5), dp(6));
        nav.setBackgroundColor(Color.rgb(238, 246, 248));
        nav.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);

        LinearLayout navRow1 = new LinearLayout(this);
        navRow1.setOrientation(LinearLayout.HORIZONTAL);
        navRow1.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        LinearLayout navRow2 = new LinearLayout(this);
        navRow2.setOrientation(LinearLayout.HORIZONTAL);
        navRow2.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);

        addAdminButton(navRow1, "کورپاڼه", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=home");
        addAdminButton(navRow1, "نوی خبر", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=publish");
        addAdminButton(navRow1, "خبرونه", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=posts");
        addAdminButton(navRow2, "پاڼې", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=pages");
        addAdminButton(navRow2, "رسنۍ او فایلونه", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=media");
        addAdminButton(navRow2, "کټګورۍ", "/wp-admin/admin.php?page=sanayeeweekly-admin-app&tab=categories");
        nav.addView(navRow1, new LinearLayout.LayoutParams(-1, -2));
        nav.addView(navRow2, new LinearLayout.LayoutParams(-1, -2));
        root.addView(nav, new LinearLayout.LayoutParams(-1, -2));

        progress = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progress.setMax(100);
        root.addView(progress, new LinearLayout.LayoutParams(-1, dp(3)));

        webView = new WebView(this);
        root.addView(webView, new LinearLayout.LayoutParams(-1, 0, 1f));
        FrameLayout appFrame = new FrameLayout(this);
        appFrame.addView(root, new FrameLayout.LayoutParams(-1, -1));
        appFrame.setOnApplyWindowInsetsListener((view, insets) -> {
            int topInset;
            int bottomInset;
            if (Build.VERSION.SDK_INT >= 30) {
                android.graphics.Insets bars = insets.getInsets(WindowInsets.Type.systemBars());
                topInset = bars.top;
                bottomInset = bars.bottom;
            } else {
                topInset = insets.getSystemWindowInsetTop();
                bottomInset = insets.getSystemWindowInsetBottom();
            }
            root.setPadding(0, topInset, 0, bottomInset);
            return insets;
        });
        View welcomeSplash = buildWelcomeSplash();
        appFrame.addView(welcomeSplash, new FrameLayout.LayoutParams(-1, -1));
        setContentView(appFrame);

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
        animateWelcomeSplash(welcomeSplash);
    }

    private View buildWelcomeSplash() {
        LinearLayout splash = new LinearLayout(this);
        splash.setOrientation(LinearLayout.VERTICAL);
        splash.setGravity(Gravity.CENTER);
        splash.setPadding(dp(25), dp(30), dp(25), dp(30));
        GradientDrawable background = new GradientDrawable(
                GradientDrawable.Orientation.TL_BR,
                new int[]{Color.rgb(5, 38, 61), Color.rgb(7, 91, 119), Color.rgb(13, 55, 81)});
        splash.setBackground(background);

        FrameLayout stage = new FrameLayout(this);
        stage.setElevation(dp(8));
        LinearLayout.LayoutParams stageParams = new LinearLayout.LayoutParams(dp(154), dp(154));
        stageParams.bottomMargin = dp(22);
        splash.addView(stage, stageParams);

        welcomeRing = new View(this);
        GradientDrawable ringDrawable = new GradientDrawable();
        ringDrawable.setShape(GradientDrawable.OVAL);
        ringDrawable.setColor(Color.TRANSPARENT);
        ringDrawable.setStroke(dp(3), Color.rgb(111, 220, 230));
        welcomeRing.setBackground(ringDrawable);
        stage.addView(welcomeRing, new FrameLayout.LayoutParams(-1, -1));

        welcomeLogo = new ImageView(this);
        welcomeLogo.setImageResource(R.drawable.sanayeeweekly_logo);
        welcomeLogo.setScaleType(ImageView.ScaleType.FIT_CENTER);
        welcomeLogo.setPadding(dp(17), dp(17), dp(17), dp(17));
        GradientDrawable logoBackground = new GradientDrawable();
        logoBackground.setShape(GradientDrawable.OVAL);
        logoBackground.setColor(Color.WHITE);
        welcomeLogo.setBackground(logoBackground);
        welcomeLogo.setClipToOutline(true);
        FrameLayout.LayoutParams logoParams = new FrameLayout.LayoutParams(dp(112), dp(112), Gravity.CENTER);
        stage.addView(welcomeLogo, logoParams);

        welcomeTitle = new TextView(this);
        welcomeTitle.setText("سنایي اونیز ته ښه راغلاست");
        welcomeTitle.setTextColor(Color.WHITE);
        welcomeTitle.setTextSize(23);
        welcomeTitle.setGravity(Gravity.CENTER);
        welcomeTitle.setTextDirection(View.TEXT_DIRECTION_RTL);
        welcomeTitle.setTypeface(null, android.graphics.Typeface.BOLD);
        welcomeTitle.setAlpha(0f);
        splash.addView(welcomeTitle, new LinearLayout.LayoutParams(-1, -2));

        welcomeCaption = new TextView(this);
        welcomeCaption.setText("د خبرونو او باوري معلوماتو خپلواکه سرچینه");
        welcomeCaption.setTextColor(Color.rgb(211, 236, 242));
        welcomeCaption.setTextSize(13);
        welcomeCaption.setGravity(Gravity.CENTER);
        welcomeCaption.setTextDirection(View.TEXT_DIRECTION_RTL);
        welcomeCaption.setAlpha(0f);
        LinearLayout.LayoutParams captionParams = new LinearLayout.LayoutParams(-1, -2);
        captionParams.topMargin = dp(8);
        splash.addView(welcomeCaption, captionParams);

        View accent = new View(this);
        GradientDrawable accentDrawable = new GradientDrawable();
        accentDrawable.setCornerRadius(dp(4));
        accentDrawable.setColor(Color.rgb(218, 177, 91));
        accent.setBackground(accentDrawable);
        LinearLayout.LayoutParams accentParams = new LinearLayout.LayoutParams(dp(54), dp(3));
        accentParams.topMargin = dp(25);
        splash.addView(accent, accentParams);
        return splash;
    }

    private void animateWelcomeSplash(View splash) {
        ObjectAnimator ringSpin = ObjectAnimator.ofFloat(welcomeRing, View.ROTATION, 0f, 360f);
        ringSpin.setDuration(2100);
        ObjectAnimator logoTurn = ObjectAnimator.ofFloat(welcomeLogo, View.ROTATION_Y, -85f, 0f, 360f);
        logoTurn.setDuration(1900);
        ObjectAnimator scaleX = ObjectAnimator.ofFloat(welcomeLogo, View.SCALE_X, 0.72f, 1.08f, 1f);
        scaleX.setDuration(1500);
        ObjectAnimator scaleY = ObjectAnimator.ofFloat(welcomeLogo, View.SCALE_Y, 0.72f, 1.08f, 1f);
        scaleY.setDuration(1500);
        ObjectAnimator titleFade = ObjectAnimator.ofFloat(welcomeTitle, View.ALPHA, 0f, 1f);
        titleFade.setDuration(900);
        titleFade.setStartDelay(350);
        ObjectAnimator captionFade = ObjectAnimator.ofFloat(welcomeCaption, View.ALPHA, 0f, 1f);
        captionFade.setDuration(800);
        captionFade.setStartDelay(650);

        AnimatorSet intro = new AnimatorSet();
        intro.playTogether(ringSpin, logoTurn, scaleX, scaleY, titleFade, captionFade);
        intro.setInterpolator(new AccelerateDecelerateInterpolator());
        intro.addListener(new AnimatorListenerAdapter() {
            @Override public void onAnimationEnd(Animator animation) {
                splash.animate().alpha(0f).setStartDelay(250).setDuration(450).withEndAction(() -> {
                    if (splash.getParent() instanceof ViewGroup) {
                        ((ViewGroup) splash.getParent()).removeView(splash);
                    }
                }).start();
            }
        });
        intro.start();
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
        button.setTextSize(11);
        button.setMaxLines(2);
        button.setTypeface(null, android.graphics.Typeface.BOLD);
        button.setGravity(Gravity.CENTER);
        button.setPadding(dp(5), dp(8), dp(5), dp(8));
        button.setBackground(rounded(Color.WHITE, dp(16), Color.rgb(210, 226, 231)));
        button.setClickable(true);
        button.setFocusable(true);
        button.setOnClickListener(v -> {
            if (webView != null) webView.loadUrl(siteRoot() + path);
        });
        LinearLayout.LayoutParams params = new LinearLayout.LayoutParams(0, dp(42), 1f);
        params.leftMargin = dp(3);
        params.rightMargin = dp(3);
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
        long now = System.currentTimeMillis();
        if (now - lastBackPress < 2000L) {
            // Close the app without sending a WordPress logout request or clearing WebView cookies.
            CookieManager.getInstance().flush();
            finish();
            return;
        }
        lastBackPress = now;
        Toast.makeText(this, "د اپ د بندولو لپاره یو ځل بیا د بېرته تګ تڼۍ کېکاږئ.", Toast.LENGTH_SHORT).show();
    }

    @Override protected void onDestroy() {
        if (fileCallback != null) {
            fileCallback.onReceiveValue(null);
            fileCallback = null;
        }
        CookieManager.getInstance().flush();
        if (webView != null) {
            webView.stopLoading();
            webView.destroy();
        }
        super.onDestroy();
    }
}
