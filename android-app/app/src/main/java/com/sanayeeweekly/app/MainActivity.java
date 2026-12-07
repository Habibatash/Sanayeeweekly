package com.sanayeeweekly.app;

import android.app.Activity;
import android.app.AlertDialog;
import android.app.DownloadManager;
import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.graphics.Color;
import android.graphics.Typeface;
import android.graphics.drawable.GradientDrawable;
import android.net.Uri;
import android.os.Bundle;
import android.os.Environment;
import android.view.Gravity;
import android.view.View;
import android.view.ViewGroup;
import android.view.WindowManager;
import android.view.inputmethod.InputMethodManager;
import android.content.Context;
import android.webkit.MimeTypeMap;
import android.widget.*;
import android.text.InputType;
import android.util.TypedValue;

import org.json.JSONArray;
import org.json.JSONObject;
import org.json.JSONException;

import java.io.BufferedReader;
import java.io.ByteArrayOutputStream;
import java.io.InputStream;
import java.io.InputStreamReader;
import java.io.OutputStream;
import java.net.HttpURLConnection;
import java.net.URL;
import java.nio.charset.StandardCharsets;
import java.util.Locale;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

public class MainActivity extends Activity {
    private static final int PICK_MEDIA = 4102;
    private static final int NAVY = Color.rgb(9, 48, 76);
    private static final int NAVY_DARK = Color.rgb(5, 35, 58);
    private static final int TEAL = Color.rgb(0, 116, 143);
    private static final int GOLD = Color.rgb(210, 174, 83);
    private static final int BACKGROUND = Color.rgb(242, 247, 250);
    private static final int INK = Color.rgb(26, 57, 75);
    private static final int MUTED = Color.rgb(111, 133, 146);

    private final ExecutorService io = Executors.newSingleThreadExecutor();
    private FrameLayout root;
    private FrameLayout pageHost;
    private View drawer;
    private View backdrop;
    private boolean drawerOpen = false;
    private String username = "";
    private String appPassword = "";
    private String currentScreen = "login";
    private long lastBackPress = 0L;
    private Uri selectedFile;
    private long editingPostId = 0L;
    private JSONArray categories = new JSONArray();
    private EditText loginUser;
    private EditText loginPassword;
    private EditText titleInput;
    private EditText authorInput;
    private EditText contentInput;
    private Spinner categorySpinner;
    private Spinner statusSpinner;
    private CheckBox importantCheck;
    private CheckBox breakingCheck;
    private TextView uploadStatus;
    private long featuredMediaId = 0L;
    private String pendingFileUrl = "";
    private String pendingFileName = "";
    private String pendingFileType = "";

    private String siteRoot() {
        return BuildConfig.SITE_URL.replaceAll("/+$", "");
    }

    @Override public void onCreate(Bundle state) {
        super.onCreate(state);
        getWindow().setStatusBarColor(NAVY_DARK);
        getWindow().setNavigationBarColor(NAVY_DARK);
        getWindow().setSoftInputMode(WindowManager.LayoutParams.SOFT_INPUT_ADJUST_RESIZE);
        showLogin();
    }

    private int dp(float value) {
        return (int)(value * getResources().getDisplayMetrics().density + 0.5f);
    }

    private GradientDrawable bg(int color, int radius, int strokeColor) {
        GradientDrawable d = new GradientDrawable();
        d.setColor(color);
        d.setCornerRadius(dp(radius));
        if (strokeColor != Color.TRANSPARENT) d.setStroke(dp(1), strokeColor);
        return d;
    }

    private TextView text(String value, int size, int color, boolean bold) {
        TextView t = new TextView(this);
        t.setText(value);
        t.setTextSize(TypedValue.COMPLEX_UNIT_SP, size);
        t.setTextColor(color);
        t.setGravity(Gravity.CENTER_VERTICAL);
        t.setTextDirection(View.TEXT_DIRECTION_RTL);
        if (bold) t.setTypeface(Typeface.DEFAULT, Typeface.BOLD);
        return t;
    }

    private LinearLayout column() {
        LinearLayout l = new LinearLayout(this);
        l.setOrientation(LinearLayout.VERTICAL);
        l.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        return l;
    }

    private LinearLayout row() {
        LinearLayout l = new LinearLayout(this);
        l.setOrientation(LinearLayout.HORIZONTAL);
        l.setGravity(Gravity.CENTER_VERTICAL);
        l.setLayoutDirection(View.LAYOUT_DIRECTION_RTL);
        return l;
    }

    private void pad(View v, int l, int t, int r, int b) {
        v.setPadding(dp(l), dp(t), dp(r), dp(b));
    }

    private void addGap(LinearLayout parent, int height) {
        View gap = new View(this);
        parent.addView(gap, new LinearLayout.LayoutParams(1, dp(height)));
    }

    private TextView button(String label, int fill, int foreground) {
        TextView b = text(label, 14, foreground, true);
        b.setGravity(Gravity.CENTER);
        b.setPadding(dp(14), dp(12), dp(14), dp(12));
        b.setBackground(bg(fill, 12, fill == Color.WHITE ? Color.rgb(218,230,235) : Color.TRANSPARENT));
        b.setClickable(true);
        b.setFocusable(true);
        return b;
    }

    private LinearLayout card() {
        LinearLayout c = column();
        c.setBackground(bg(Color.WHITE, 18, Color.rgb(221,232,237)));
        pad(c, 15, 14, 15, 14);
        return c;
    }

    private EditText edit(String hint, boolean multiline, boolean password) {
        EditText e = new EditText(this);
        e.setSingleLine(!multiline);
        e.setTextSize(14);
        e.setTextColor(INK);
        e.setHintTextColor(MUTED);
        e.setHint(hint);
        e.setTextDirection(View.TEXT_DIRECTION_RTL);
        e.setGravity(Gravity.RIGHT | (multiline ? Gravity.TOP : Gravity.CENTER_VERTICAL));
        e.setPadding(dp(13), dp(10), dp(13), dp(10));
        e.setBackground(bg(Color.WHITE, 10, Color.rgb(210,224,231)));
        if (multiline) e.setMinLines(5);
        if (password) e.setInputType(InputType.TYPE_CLASS_TEXT | InputType.TYPE_TEXT_VARIATION_PASSWORD);
        return e;
    }

    private void setupRoot(boolean withDrawer) {
        root = new FrameLayout(this);
        root.setBackgroundColor(BACKGROUND);
        LinearLayout shell = column();
        root.addView(shell, new FrameLayout.LayoutParams(-1,-1));
        if (withDrawer) {
            LinearLayout top = row();
            top.setBackgroundColor(NAVY);
            pad(top, 13, 10, 13, 10);
            TextView menu = text("☰", 25, Color.WHITE, true);
            menu.setGravity(Gravity.CENTER);
            menu.setBackground(bg(Color.rgb(25,75,105), 11, Color.rgb(75,121,145)));
            top.addView(menu, new LinearLayout.LayoutParams(dp(46),dp(44)));
            menu.setOnClickListener(v -> openDrawer());
            ImageView logo = new ImageView(this);
            logo.setImageResource(R.drawable.sanayeeweekly_logo);
            logo.setScaleType(ImageView.ScaleType.FIT_CENTER);
            LinearLayout.LayoutParams lp = new LinearLayout.LayoutParams(dp(38),dp(38));
            lp.setMargins(dp(10),0,dp(8),0);
            top.addView(logo,lp);
            LinearLayout titleBox = column();
            TextView title = text("سنایي اونیز",18,Color.WHITE,true);
            TextView sub = text("د خپرونو مدیریتي مرکز",10,Color.rgb(208,230,240),false);
            titleBox.addView(title);
            titleBox.addView(sub);
            top.addView(titleBox,new LinearLayout.LayoutParams(0,-2,1f));
            shell.addView(top,new LinearLayout.LayoutParams(-1,-2));
        }
        pageHost = new FrameLayout(this);
        shell.addView(pageHost,new LinearLayout.LayoutParams(-1,0,1f));
        if (withDrawer) buildDrawer();
        setContentView(root);
    }

    private void buildDrawer() {
        backdrop = new View(this);
        backdrop.setBackgroundColor(0x88001225);
        backdrop.setVisibility(View.GONE);
        root.addView(backdrop,new FrameLayout.LayoutParams(-1,-1));
        backdrop.setOnClickListener(v -> closeDrawer());

        LinearLayout panel = column();
        panel.setBackground(new GradientDrawable(GradientDrawable.Orientation.TOP_BOTTOM,
                new int[]{NAVY_DARK,NAVY,Color.rgb(8,65,91)}));
        pad(panel,15,20,15,16);
        FrameLayout.LayoutParams p = new FrameLayout.LayoutParams(dp(300),-1,Gravity.RIGHT | Gravity.TOP);
        p.setMargins(0,0,0,0);
        drawer = panel;
        root.addView(drawer,p);
        drawer.setTranslationX(dp(310));

        LinearLayout brand = row();
        ImageView logo = new ImageView(this);
        logo.setImageResource(R.drawable.sanayeeweekly_logo);
        logo.setBackground(bg(Color.WHITE,12,Color.WHITE));
        logo.setPadding(dp(4),dp(4),dp(4),dp(4));
        brand.addView(logo,new LinearLayout.LayoutParams(dp(54),dp(54)));
        LinearLayout brandText = column();
        pad(brandText,11,0,0,0);
        brandText.addView(text("سنایي اونیز",19,Color.WHITE,true));
        brandText.addView(text("د خپرونو مدیریتي مرکز",10,Color.rgb(197,222,235),false));
        brand.addView(brandText,new LinearLayout.LayoutParams(0,-2,1f));
        TextView close = text("×",28,Color.WHITE,false);
        close.setGravity(Gravity.CENTER);
        brand.addView(close,new LinearLayout.LayoutParams(dp(30),dp(46)));
        close.setOnClickListener(v -> closeDrawer());
        panel.addView(brand);
        addGap(panel,17);
        View line = new View(this);
        line.setBackgroundColor(0x44FFFFFF);
        panel.addView(line,new LinearLayout.LayoutParams(-1,dp(1)));
        addGap(panel,14);
        panel.addView(text(username,14,Color.WHITE,true));
        panel.addView(text("مدیریتي حساب",10,Color.rgb(197,222,235),false));
        addGap(panel,17);
        String[][] items = {
                {"لنډیز","home"},{"خبرونه","posts"},{"نوی خبر","publish"},
                {"انځورونه او فایلونه","media"},{"کټګورۍ","categories"},{"پاڼې","pages"}
        };
        for (String[] item : items) {
            TextView v = text("▤     " + item[0],15,Color.rgb(235,244,249),true);
            pad(v,13,12,13,12);
            v.setBackground(bg(Color.rgb(18,67,94),12,0x22FFFFFF));
            LinearLayout.LayoutParams ip = new LinearLayout.LayoutParams(-1,-2);
            ip.bottomMargin = dp(7);
            panel.addView(v,ip);
            v.setOnClickListener(view -> { closeDrawer(); navigate(item[1]); });
        }
        View spacer = new View(this);
        panel.addView(spacer,new LinearLayout.LayoutParams(1,0,1f));
        TextView site = text("↗   ویب‌سایټ لیدل",13,Color.rgb(219,236,244),true);
        pad(site,12,12,12,12);
        panel.addView(site);
        site.setOnClickListener(v -> {
            Intent intent=new Intent(Intent.ACTION_VIEW,Uri.parse(siteRoot()));
            try { startActivity(intent); } catch (ActivityNotFoundException ignored) {}
        });
        TextView logout = text("⇥   له حسابه وتل",13,Color.rgb(255,218,211),true);
        pad(logout,12,12,12,12);
        panel.addView(logout);
        logout.setOnClickListener(v -> {
            appPassword=""; username="";
            closeDrawer(); showLogin();
        });
    }

    private void openDrawer() {
        if (drawer == null || drawerOpen) return;
        drawerOpen=true;
        backdrop.setVisibility(View.VISIBLE);
        drawer.animate().translationX(0).setDuration(230).start();
    }

    private void closeDrawer() {
        if (drawer == null || !drawerOpen) return;
        drawerOpen=false;
        drawer.animate().translationX(dp(310)).setDuration(200).withEndAction(() -> backdrop.setVisibility(View.GONE)).start();
    }

    private void showLogin() {
        currentScreen="login";
        setupRoot(false);
        ScrollView scroll=new ScrollView(this);
        LinearLayout box=column();
        box.setGravity(Gravity.CENTER_HORIZONTAL);
        pad(box,22,24,22,25);
        scroll.addView(box);
        pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));

        ImageView logo=new ImageView(this);
        logo.setImageResource(R.drawable.sanayeeweekly_logo);
        logo.setBackground(bg(Color.WHITE,24,Color.rgb(221,232,237)));
        logo.setPadding(dp(12),dp(12),dp(12),dp(12));
        LinearLayout.LayoutParams logoLp=new LinearLayout.LayoutParams(dp(132),dp(132));
        logoLp.bottomMargin=dp(13);
        box.addView(logo,logoLp);
        TextView name=text("سنایي اونیز",26,NAVY,true);
        name.setGravity(Gravity.CENTER);
        box.addView(name,new LinearLayout.LayoutParams(-1,-2));
        TextView caption=text("د خپرونو مدیریتي اپ",13,MUTED,false);
        caption.setGravity(Gravity.CENTER);
        box.addView(caption,new LinearLayout.LayoutParams(-1,-2));
        addGap(box,22);

        LinearLayout form=card();
        form.addView(text("مدیريتي حساب ته ننوتل",18,INK,true));
        addGap(form,12);
        form.addView(text("د WordPress کارن نوم",12,MUTED,true));
        loginUser=edit("کارن نوم",false,false);
        form.addView(loginUser,new LinearLayout.LayoutParams(-1,dp(48)));
        addGap(form,10);
        form.addView(text("د اپ ځانګړی پاسورډ",12,MUTED,true));
        loginPassword=edit("Application Password",false,true);
        form.addView(loginPassword,new LinearLayout.LayoutParams(-1,dp(48)));
        addGap(form,8);
        form.addView(text("یادونه: له WordPress → Users → Profile څخه Application Password جوړ کړئ. د عادي حساب پاسورډ مه ورکوئ.",10,MUTED,false));
        addGap(form,15);
        TextView login=button("ننوتل",TEAL,Color.WHITE);
        form.addView(login,new LinearLayout.LayoutParams(-1,dp(48)));
        login.setOnClickListener(v -> doLogin());
        box.addView(form,new LinearLayout.LayoutParams(-1,-2));
        addGap(box,16);
        TextView address=text(siteRoot(),10,MUTED,false);
        address.setGravity(Gravity.CENTER);
        box.addView(address,new LinearLayout.LayoutParams(-1,-2));
    }

    private void doLogin() {
        String u=loginUser.getText().toString().trim();
        String p=loginPassword.getText().toString().trim();
        if(u.isEmpty()||p.isEmpty()){toast("کارن نوم او د اپ پاسورډ ولیکئ.");return;}
        username=u;appPassword=p;
        hideKeyboard();
        loading(true);
        io.execute(() -> {
            try {
                JSONObject diagnostics=api("GET","/wp-json/sanayeeweekly-native/v1/diagnostics",null);
                if (!diagnostics.optBoolean("authenticated",false)) throw new Exception("WordPress ستا د کارن ننوتل ونه پېژندل.");
                if (!diagnostics.optBoolean("can_manage",false)) {
                    JSONArray roles=diagnostics.optJSONArray("roles");
                    String roleText=roles==null?"نامعلوم":roles.toString();
                    throw new Exception("ستا حساب پېژندل شوی، خو د خبرونو د مدیریت اجازه نه لري. ستا رول: "+roleText+". د WordPress له All Users څخه Administrator رول وټاکه.");
                }
                JSONObject me=api("GET","/wp-json/sanayeeweekly-native/v1/me",null);
                runOnUiThread(() -> {loading(false);toast("ښه راغلاست، "+me.optString("name",u));navigate("home");});
            } catch(Exception e) {
                runOnUiThread(() -> {loading(false);showError("ننوتل بریالي نه شول",friendlyError(e));});
            }
        });
    }

    private void navigate(String screen) {
        currentScreen=screen;
        selectedFile=null;
        featuredMediaId=0L;
        if ("home".equals(screen)) showDashboard();
        else if ("posts".equals(screen)) showPosts();
        else if ("publish".equals(screen)) showPostForm(0L);
        else if ("media".equals(screen)) showMedia();
        else if ("categories".equals(screen)) showCategories();
        else if ("pages".equals(screen)) showPages();
        else showDashboard();
    }

    private void showDashboard() {
        currentScreen="home";
        setupRoot(true);
        ScrollView scroll=new ScrollView(this);
        LinearLayout body=column();pad(body,12,13,12,20);scroll.addView(body);
        pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        body.addView(text("لنډیز",22,INK,true));
        addGap(body,10);
        LinearLayout stats=row();
        body.addView(stats,new LinearLayout.LayoutParams(-1,-2));
        TextView loading=text("معلومات راځي...",12,MUTED,false);body.addView(loading);
        LinearLayout quick=card();addGap(body,12);body.addView(quick);
        quick.addView(text("چټک کارونه",16,INK,true));addGap(quick,10);
        addActionButton(quick,"＋ نوی خبر","publish");
        addActionButton(quick,"▧ رسنۍ او فایلونه","media");
        addActionButton(quick,"▤ ټول خبرونه","posts");
        addGap(body,12);
        LinearLayout recent=card();body.addView(recent);
        recent.addView(text("وروستي خبرونه",16,INK,true));addGap(recent,8);

        io.execute(() -> {
            try {
                JSONObject data=api("GET","/wp-json/sanayeeweekly-native/v1/dashboard",null);
                runOnUiThread(() -> {
                    loading.setVisibility(View.GONE);
                    stats.removeAllViews();
                    addStat(stats,"خپرې شوي",data.optInt("published"));
                    addStat(stats,"مسودې",data.optInt("draft"));
                    addStat(stats,"فایلونه",data.optInt("media"));
                    JSONArray list=data.optJSONArray("recent");
                    if(list!=null) for(int i=0;i<list.length();i++) addPostCard(recent,list.optJSONObject(i),true);
                });
            } catch(Exception e) {runOnUiThread(() -> loading.setText(friendlyError(e)));}
        });
    }

    private void addStat(LinearLayout parent,String label,int value) {
        LinearLayout c=card();
        c.setGravity(Gravity.CENTER);
        TextView v=text(String.valueOf(value),25,TEAL,true);v.setGravity(Gravity.CENTER);
        TextView l=text(label,11,MUTED,true);l.setGravity(Gravity.CENTER);
        c.addView(v);c.addView(l);
        LinearLayout.LayoutParams p=new LinearLayout.LayoutParams(0,-2,1f);p.setMargins(dp(3),0,dp(3),0);
        parent.addView(c,p);
    }

    private void addActionButton(LinearLayout parent,String label,String target) {
        TextView b=button(label,Color.rgb(231,244,248),NAVY);
        LinearLayout.LayoutParams p=new LinearLayout.LayoutParams(-1,dp(45));p.bottomMargin=dp(7);
        parent.addView(b,p);b.setOnClickListener(v -> navigate(target));
    }

    private void showPosts() {
        currentScreen="posts";setupRoot(true);
        LinearLayout body=column();pad(body,12,12,12,16);
        ScrollView scroll=new ScrollView(this);scroll.addView(body);pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        LinearLayout head=row();head.addView(text("خبرونه",21,INK,true),new LinearLayout.LayoutParams(0,-2,1f));
        TextView add=button("＋ نوی خبر",TEAL,Color.WHITE);head.addView(add,new LinearLayout.LayoutParams(-2,dp(42)));add.setOnClickListener(v -> showPostForm(0L));
        body.addView(head);addGap(body,10);
        LinearLayout list=column();body.addView(list);
        TextView state=text("خبرونه راځي...",12,MUTED,false);list.addView(state);
        io.execute(() -> {
            try {
                JSONObject response=api("GET","/wp-json/sanayeeweekly-native/v1/posts?per_page=60",null);
                JSONArray items=response.optJSONArray("items");
                runOnUiThread(() -> {
                    list.removeAllViews();
                    if(items==null||items.length()==0){list.addView(text("تر اوسه خبر نشته.",13,MUTED,false));return;}
                    for(int i=0;i<items.length();i++) addPostCard(list,items.optJSONObject(i),false);
                });
            } catch(Exception e){runOnUiThread(() -> state.setText(friendlyError(e)));}
        });
    }

    private void addPostCard(LinearLayout parent,JSONObject post,boolean compact) {
        if(post==null)return;
        LinearLayout c=card();
        LinearLayout.LayoutParams cp=new LinearLayout.LayoutParams(-1,-2);cp.bottomMargin=dp(9);parent.addView(c,cp);
        String title=post.optString("title","بې سرلیکه خبر");
        c.addView(text(title,14,INK,true));
        addGap(c,5);
        String meta=post.optString("date","")+"  ·  "+post.optString("status","");
        c.addView(text(meta,10,MUTED,false));
        JSONArray cats=post.optJSONArray("categories");
        if(cats!=null&&cats.length()>0)c.addView(text("کټګوري: "+cats.optJSONObject(0).optString("name"),10,TEAL,true));
        addGap(c,8);
        LinearLayout actions=row();
        c.addView(actions);
        TextView edit=button("سمون",Color.rgb(232,243,247),NAVY);
        actions.addView(edit,new LinearLayout.LayoutParams(0,dp(36),1f));
        edit.setOnClickListener(v -> showPostForm(post.optLong("id")));
        if(post.optLong("id")>0){
            TextView delete=button("حذف",Color.rgb(255,238,237),Color.rgb(174,55,52));
            LinearLayout.LayoutParams p=new LinearLayout.LayoutParams(0,dp(36),1f);p.setMargins(dp(7),0,0,0);
            actions.addView(delete,p);
            delete.setOnClickListener(v -> confirmDeletePost(post.optLong("id"),title));
        }
        if(!compact && post.optString("link").startsWith("http")){
            TextView open=button("لیدل",Color.WHITE,TEAL);
            LinearLayout.LayoutParams p=new LinearLayout.LayoutParams(0,dp(36),1f);p.setMargins(dp(7),0,0,0);
            actions.addView(open,p);open.setOnClickListener(v -> openUrl(post.optString("link")));
        }
    }

    private void confirmDeletePost(long id,String title) {
        new AlertDialog.Builder(this).setTitle("خبر حذف کړئ؟").setMessage(title)
                .setNegativeButton("نه",null).setPositiveButton("هو، حذف یې کړه",(d,w) -> {
                    io.execute(() -> {
                        try {api("DELETE","/wp-json/sanayeeweekly-native/v1/posts/"+id,null);runOnUiThread(() -> {toast("خبر حذف شو.");showPosts();});}
                        catch(Exception e){runOnUiThread(() -> showError("حذف ناکام شو",friendlyError(e)));}
                    });
                }).show();
    }

    private void showPostForm(long id) {
        currentScreen="publish";editingPostId=id;selectedFile=null;featuredMediaId=0L;pendingFileUrl="";pendingFileName="";
        setupRoot(true);
        ScrollView scroll=new ScrollView(this);
        LinearLayout body=column();pad(body,12,12,12,18);scroll.addView(body);pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        body.addView(text(id>0?"خبر سمول":"نوی خبر",21,INK,true));addGap(body,10);
        LinearLayout form=card();body.addView(form);
        titleInput=edit("د خبر سرلیک",false,false);form.addView(text("سرلیک",12,MUTED,true));form.addView(titleInput,new LinearLayout.LayoutParams(-1,dp(48)));
        addGap(form,8);
        form.addView(text("د لیکوال نوم (اختیاري)",12,MUTED,true));
        authorInput=edit("د لیکوال نوم ولیکئ",false,false);
        form.addView(authorInput,new LinearLayout.LayoutParams(-1,dp(48)));
        addGap(form,9);
        contentInput=edit("د خبر بشپړ متن ولیکئ...",true,false);form.addView(text("د خبر متن",12,MUTED,true));form.addView(contentInput,new LinearLayout.LayoutParams(-1,dp(170)));
        addGap(form,9);
        form.addView(text("کټګوري",12,MUTED,true));
        categorySpinner=new Spinner(this);form.addView(categorySpinner,new LinearLayout.LayoutParams(-1,dp(48)));
        form.addView(text("د خپرولو حالت",12,MUTED,true));
        statusSpinner=new Spinner(this);
        String[] statuses={"خپرول","مسوده","د مدیر تایید ته"};
        ArrayAdapter<String> statusAdapter=new ArrayAdapter<>(this,android.R.layout.simple_spinner_dropdown_item,statuses);
        statusSpinner.setAdapter(statusAdapter);form.addView(statusSpinner,new LinearLayout.LayoutParams(-1,dp(48)));
        importantCheck=new CheckBox(this);importantCheck.setText("مهم خبر");importantCheck.setTextDirection(View.TEXT_DIRECTION_RTL);form.addView(importantCheck);
        breakingCheck=new CheckBox(this);breakingCheck.setText("بېړنی خبر");breakingCheck.setTextDirection(View.TEXT_DIRECTION_RTL);form.addView(breakingCheck);
        addGap(form,7);
        TextView choose=button("▧  د خبر انځور یا فایل وټاکئ",Color.rgb(232,244,248),NAVY);
        form.addView(choose,new LinearLayout.LayoutParams(-1,dp(45)));
        uploadStatus=text("لا فایل نه دی ټاکل شوی.",10,MUTED,false);form.addView(uploadStatus);
        choose.setOnClickListener(v -> pickFile());
        addGap(form,13);
        TextView save=button(id>0?"بدلونونه خوندي کړه":"خبر ثبت کړه",TEAL,Color.WHITE);
        form.addView(save,new LinearLayout.LayoutParams(-1,dp(48)));
        save.setOnClickListener(v -> savePost());
        io.execute(() -> {
            try {
                JSONArray cats=(JSONArray)apiRaw("GET","/wp-json/sanayeeweekly-native/v1/categories",null);
                JSONObject existing=id>0?api("GET","/wp-json/sanayeeweekly-native/v1/posts/"+id,null):null;
                runOnUiThread(() -> {
                    categories=cats;
                    String[] names=new String[cats.length()];
                    int selected=0;
                    for(int i=0;i<cats.length();i++){JSONObject item=cats.optJSONObject(i);names[i]=item.optString("name");if(existing!=null&&existing.optJSONArray("categories")!=null&&existing.optJSONArray("categories").length()>0&&item.optInt("id")==existing.optJSONArray("categories").optJSONObject(0).optInt("id"))selected=i;}
                    ArrayAdapter<String> adapter=new ArrayAdapter<>(this,android.R.layout.simple_spinner_dropdown_item,names);
                    categorySpinner.setAdapter(adapter);if(names.length>0)categorySpinner.setSelection(selected);
                    if(existing!=null){titleInput.setText(existing.optString("title"));authorInput.setText(existing.optString("author_name"));contentInput.setText(existing.optString("content"));importantCheck.setChecked(existing.optBoolean("important"));breakingCheck.setChecked(existing.optBoolean("breaking"));String st=existing.optString("status");statusSpinner.setSelection("publish".equals(st)?0:("pending".equals(st)?2:1));}
                });
            } catch(Exception e){runOnUiThread(() -> showError("معلومات نه شول لوستلای",friendlyError(e)));}
        });
    }

    private void pickFile() {
        Intent intent=new Intent(Intent.ACTION_OPEN_DOCUMENT);
        intent.addCategory(Intent.CATEGORY_OPENABLE);
        intent.setType("*/*");
        try{startActivityForResult(intent,PICK_MEDIA);}catch(ActivityNotFoundException e){toast("د فایل ټاکلو وسیله ونه موندل شوه.");}
    }

    @Override protected void onActivityResult(int requestCode,int resultCode,Intent data) {
        super.onActivityResult(requestCode,resultCode,data);
        if(requestCode==PICK_MEDIA+1 && resultCode==RESULT_OK && data!=null && data.getData()!=null) {
            Uri uri=data.getData();
            io.execute(() -> {
                try {
                    uploadFile(uri);
                    runOnUiThread(() -> {toast("فایل رسنیو ته پورته شو.");showMedia();});
                } catch(Exception e) {
                    runOnUiThread(() -> showError("فایل پورته نه شو",friendlyError(e)));
                }
            });
            return;
        }
        if(requestCode==PICK_MEDIA && resultCode==RESULT_OK && data!=null && data.getData()!=null) {
            selectedFile=data.getData();
            try{getContentResolver().takePersistableUriPermission(selectedFile,Intent.FLAG_GRANT_READ_URI_PERMISSION);}catch(Exception ignored){}
            String name=queryFileName(selectedFile);
            uploadStatus.setText("فایل ټاکل شوی: "+name+" — پورته کېږي...");
            io.execute(() -> {
                try{
                    JSONObject media=uploadFile(selectedFile);
                    runOnUiThread(() -> {
                        pendingFileUrl=media.optString("url");pendingFileName=media.optString("title");
                        pendingFileType=media.optString("type");
                        if("image".equals(pendingFileType))featuredMediaId=media.optLong("id");
                        uploadStatus.setText("فایل پورته شو: "+pendingFileName);
                        toast("فایل رسنیو ته پورته شو.");
                    });
                }catch(Exception e){runOnUiThread(() -> uploadStatus.setText("فایل پورته نه شو: "+friendlyError(e)));}
            });
        }
    }

    private String queryFileName(Uri uri) {
        android.database.Cursor cursor=null;
        try{
            cursor=getContentResolver().query(uri,null,null,null,null);
            if(cursor!=null&&cursor.moveToFirst()){
                int idx=cursor.getColumnIndex(android.provider.OpenableColumns.DISPLAY_NAME);
                if(idx>=0)return cursor.getString(idx);
            }
        }catch(Exception ignored){}finally{if(cursor!=null)cursor.close();}
        return "file";
    }

    private void savePost() {
        String title=titleInput.getText().toString().trim();
        if(title.isEmpty()){toast("د خبر سرلیک ولیکئ.");return;}
        if(categorySpinner.getSelectedItem()==null){toast("کټګوري نشته؛ لومړی کټګوري جوړه کړئ.");return;}
        int position=categorySpinner.getSelectedItemPosition();
        int category=categories.optJSONObject(position).optInt("id");
        String[] states={"publish","draft","pending"};
        JSONObject body=new JSONObject();
        try{
            body.put("title",title);
            body.put("author_name",authorInput.getText().toString().trim());
            String content=contentInput.getText().toString();
            if(!pendingFileUrl.isEmpty() && !"image".equals(pendingFileType)){
                content += "\n\n<p><a href=\"" + pendingFileUrl + "\">" + pendingFileName + " — فایل پرانیزئ / ښکته کړئ</a></p>";
            }
            body.put("content",content);
            body.put("status",states[Math.min(statusSpinner.getSelectedItemPosition(),2)]);
            body.put("category",category);
            body.put("featured_media",featuredMediaId);
            body.put("important",importantCheck.isChecked());
            body.put("breaking",breakingCheck.isChecked());
        }catch(JSONException ignored){}
        final JSONObject payload=body;
        final String endpoint=editingPostId>0?"/wp-json/sanayeeweekly-native/v1/posts/"+editingPostId:"/wp-json/sanayeeweekly-native/v1/posts";
        io.execute(() -> {
            try{
                api("POST",endpoint,payload);
                runOnUiThread(() -> {toast("خبر په بریالیتوب ثبت شو.");navigate("posts");});
            }catch(Exception e){runOnUiThread(() -> showError("خبر ثبت نه شو",friendlyError(e)));}
        });
    }

    private void showMedia() {
        currentScreen="media";setupRoot(true);
        LinearLayout body=column();pad(body,12,12,12,15);
        ScrollView scroll=new ScrollView(this);scroll.addView(body);pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        body.addView(text("انځورونه او فایلونه",20,INK,true));
        TextView upload=button("＋ فایل پورته کړه",TEAL,Color.WHITE);
        LinearLayout.LayoutParams up=new LinearLayout.LayoutParams(-1,dp(45));up.topMargin=dp(10);body.addView(upload,up);
        upload.setOnClickListener(v -> pickFileForLibrary());
        addGap(body,10);
        LinearLayout list=column();body.addView(list);
        TextView status=text("کتابتون راځي...",12,MUTED,false);list.addView(status);
        io.execute(() -> {
            try{
                JSONArray items=(JSONArray)apiRaw("GET","/wp-json/sanayeeweekly-native/v1/media?per_page=60",null);
                runOnUiThread(() -> {list.removeAllViews();for(int i=0;i<items.length();i++)addMediaCard(list,items.optJSONObject(i));if(items.length()==0)list.addView(text("فایل نشته.",12,MUTED,false));});
            }catch(Exception e){runOnUiThread(() -> status.setText(friendlyError(e)));}
        });
    }

    private void pickFileForLibrary() {
        Intent i=new Intent(Intent.ACTION_OPEN_DOCUMENT);i.addCategory(Intent.CATEGORY_OPENABLE);i.setType("*/*");
        try{startActivityForResult(i,PICK_MEDIA+1);}catch(Exception e){toast("د فایل ټاکلو وسیله نشته.");}
    }

    private void addMediaCard(LinearLayout parent,JSONObject media) {
        if(media==null)return;
        LinearLayout c=card();LinearLayout.LayoutParams cp=new LinearLayout.LayoutParams(-1,-2);cp.bottomMargin=dp(8);parent.addView(c,cp);
        String type=media.optString("type","file").toUpperCase(Locale.ROOT);
        c.addView(text(type+"   ·   "+media.optString("title"),13,INK,true));
        c.addView(text(media.optString("mime")+"  ·  "+media.optString("date"),10,MUTED,false));
        LinearLayout actions=row();c.addView(actions);
        TextView open=button("پرانیستل",Color.rgb(231,244,248),NAVY);
        actions.addView(open,new LinearLayout.LayoutParams(0,dp(36),1f));
        open.setOnClickListener(v -> openUrl(media.optString("url")));
        TextView download=button("ښکته کول",Color.WHITE,TEAL);
        LinearLayout.LayoutParams dlp=new LinearLayout.LayoutParams(0,dp(36),1f);dlp.setMargins(dp(6),0,0,0);actions.addView(download,dlp);
        download.setOnClickListener(v -> download(media.optString("url"),media.optString("title")));
        TextView delete=button("حذف",Color.rgb(255,238,237),Color.rgb(174,55,52));
        LinearLayout.LayoutParams xlp=new LinearLayout.LayoutParams(0,dp(36),1f);xlp.setMargins(dp(6),0,0,0);actions.addView(delete,xlp);
        delete.setOnClickListener(v -> new AlertDialog.Builder(this).setTitle("فایل حذف کړئ؟").setMessage(media.optString("title")).setNegativeButton("نه",null).setPositiveButton("حذف",(dialog,w)->io.execute(()->{
            try{api("DELETE","/wp-json/sanayeeweekly-native/v1/media/"+media.optLong("id"),null);runOnUiThread(()->{toast("فایل حذف شو.");showMedia();});}
            catch(Exception e){runOnUiThread(()->showError("حذف ناکام شو",friendlyError(e)));}
        })).show());
    }

    private void showCategories() {
        currentScreen="categories";setupRoot(true);
        LinearLayout body=column();pad(body,12,13,12,18);
        ScrollView scroll=new ScrollView(this);scroll.addView(body);pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        body.addView(text("کټګورۍ",21,INK,true));addGap(body,9);
        LinearLayout list=column();body.addView(list);list.addView(text("کټګورۍ راځي...",12,MUTED,false));
        io.execute(()->{
            try{
                JSONArray items=(JSONArray)apiRaw("GET","/wp-json/sanayeeweekly-native/v1/categories",null);
                runOnUiThread(()->{list.removeAllViews();for(int i=0;i<items.length();i++){JSONObject item=items.optJSONObject(i);LinearLayout c=card();LinearLayout.LayoutParams p=new LinearLayout.LayoutParams(-1,-2);p.bottomMargin=dp(7);list.addView(c,p);c.addView(text(item.optString("name"),14,INK,true));c.addView(text(item.optInt("count")+" خبرونه",10,MUTED,false));}if(items.length()==0)list.addView(text("کټګوري نشته.",12,MUTED,false));});
            }catch(Exception e){runOnUiThread(()->list.addView(text(friendlyError(e),11,Color.RED,false)));}
        });
    }

    private void showPages() {
        currentScreen="pages";setupRoot(true);
        LinearLayout body=column();pad(body,12,12,12,15);ScrollView scroll=new ScrollView(this);scroll.addView(body);pageHost.addView(scroll,new FrameLayout.LayoutParams(-1,-1));
        body.addView(text("پاڼې",21,INK,true));addGap(body,10);
        LinearLayout list=column();body.addView(list);
        io.execute(()->{
            try{
                JSONArray pages=(JSONArray)apiRaw("GET","/wp-json/sanayeeweekly-native/v1/pages",null);
                runOnUiThread(()->{for(int i=0;i<pages.length();i++){JSONObject p=pages.optJSONObject(i);LinearLayout c=card();LinearLayout.LayoutParams cp=new LinearLayout.LayoutParams(-1,-2);cp.bottomMargin=dp(8);list.addView(c,cp);c.addView(text(p.optString("title"),13,INK,true));c.addView(text(p.optString("date"),10,MUTED,false));TextView open=button("پاڼه پرانیزئ",Color.rgb(231,244,248),NAVY);c.addView(open);open.setOnClickListener(v->openUrl(p.optString("link")));}});
            }catch(Exception e){runOnUiThread(()->showError("پاڼې ونه لوستل شوې",friendlyError(e)));}
        });
    }

    private JSONObject api(String method,String path,JSONObject body)throws Exception{
        Object o=apiRaw(method,path,body);
        if(o instanceof JSONObject)return (JSONObject)o;
        return new JSONObject();
    }

    private Object apiRaw(String method,String path,JSONObject body)throws Exception{
        HttpURLConnection connection=null;
        try{
            URL url=new URL(siteRoot()+path);
            connection=(HttpURLConnection)url.openConnection();
            connection.setRequestMethod(method);
            connection.setConnectTimeout(20000);
            connection.setReadTimeout(30000);
            connection.setRequestProperty("Accept","application/json");
            connection.setRequestProperty("Authorization",authorization());
            connection.setRequestProperty("X-Sanayeeweekly-Authorization",authorization());
            if(body!=null){
                connection.setDoOutput(true);
                connection.setRequestProperty("Content-Type","application/json; charset=UTF-8");
                byte[] bytes=body.toString().getBytes(StandardCharsets.UTF_8);
                try(OutputStream out=connection.getOutputStream()){out.write(bytes);}
            }
            int code=connection.getResponseCode();
            InputStream stream=code>=200&&code<400?connection.getInputStream():connection.getErrorStream();
            String response=readAll(stream);
            if(code<200||code>=300){
                String message="HTTP "+code;
                try{JSONObject error=new JSONObject(response);message=error.optString("message",message);}catch(Exception ignored){}
                throw new Exception(message);
            }
            if(response.trim().startsWith("["))return new JSONArray(response);
            if(response.trim().startsWith("{"))return new JSONObject(response);
            return response;
        }finally{if(connection!=null)connection.disconnect();}
    }

    private String authorization() {
        String raw=username+":"+appPassword.replace(" ","");
        return "Basic "+android.util.Base64.encodeToString(raw.getBytes(StandardCharsets.UTF_8),android.util.Base64.NO_WRAP);
    }

    private JSONObject uploadFile(Uri uri)throws Exception{
        String boundary="----Sanayeeweekly"+System.currentTimeMillis();
        HttpURLConnection conn=null;
        try{
            URL url=new URL(siteRoot()+"/wp-json/sanayeeweekly-native/v1/media");
            conn=(HttpURLConnection)url.openConnection();
            conn.setConnectTimeout(30000);conn.setReadTimeout(60000);
            conn.setRequestMethod("POST");conn.setDoOutput(true);
            conn.setRequestProperty("Authorization",authorization());
            conn.setRequestProperty("X-Sanayeeweekly-Authorization",authorization());
            conn.setRequestProperty("Accept","application/json");
            conn.setRequestProperty("Content-Type","multipart/form-data; boundary="+boundary);
            String name=queryFileName(uri);
            String mime=getContentResolver().getType(uri);if(mime==null)mime="application/octet-stream";
            try(OutputStream out=conn.getOutputStream()){
                String header="--"+boundary+"\r\nContent-Disposition: form-data; name=\"file\"; filename=\""+name.replace("\"","")+"\"\r\nContent-Type: "+mime+"\r\n\r\n";
                out.write(header.getBytes(StandardCharsets.UTF_8));
                try(InputStream in=getContentResolver().openInputStream(uri)){
                    if(in==null)throw new Exception("فایل پرانیستل نه شو.");
                    byte[] buffer=new byte[8192];int n;
                    while((n=in.read(buffer))!=-1)out.write(buffer,0,n);
                }
                out.write(("\r\n--"+boundary+"--\r\n").getBytes(StandardCharsets.UTF_8));
            }
            int code=conn.getResponseCode();
            String response=readAll(code>=200&&code<300?conn.getInputStream():conn.getErrorStream());
            if(code<200||code>=300){String message="فایل پورته نه شو ("+code+")";try{message=new JSONObject(response).optString("message",message);}catch(Exception ignored){}throw new Exception(message);}
            return new JSONObject(response);
        }finally{if(conn!=null)conn.disconnect();}
    }

    private String readAll(InputStream stream)throws Exception{
        if(stream==null)return "";
        StringBuilder b=new StringBuilder();
        try(BufferedReader reader=new BufferedReader(new InputStreamReader(stream,StandardCharsets.UTF_8))){
            String line;while((line=reader.readLine())!=null)b.append(line);
        }
        return b.toString();
    }

    private String friendlyError(Exception e){
        String m=e.getMessage()==null?"ناڅرګنده تېروتنه":e.getMessage();
        if(m.contains("401")||m.toLowerCase(Locale.ROOT).contains("unauthorized")||m.contains("کارن ونه پېژندل"))return "WordPress ستا د کارن ننوتل ونه پېژندل. Username او Application Password بیا وګوره؛ عادي حسابي پاسورډ مه کاروه.";
        if(m.contains("403")||m.toLowerCase(Locale.ROOT).contains("forbidden")||m.contains("صلاحیت نه لري"))return m;
        if(m.contains("UnknownHost")||m.contains("Unable to resolve"))return "انټرنېټ یا د وېب‌سایټ پته وڅېړئ.";
        if(m.contains("502")||m.contains("Gateway"))return "سرور موقتي ځواب نه ورکوي؛ لږ وروسته هڅه وکړئ.";
        return m;
    }

    private void download(String url,String filename){
        try{
            DownloadManager manager=(DownloadManager)getSystemService(DOWNLOAD_SERVICE);
            DownloadManager.Request req=new DownloadManager.Request(Uri.parse(url));
            req.setTitle(filename);req.setDescription("سنایي اونیز — د فایل ښکته کول");
            req.setNotificationVisibility(DownloadManager.Request.VISIBILITY_VISIBLE_NOTIFY_COMPLETED);
            req.setAllowedOverMetered(true);req.setAllowedOverRoaming(true);
            req.setDestinationInExternalPublicDir(Environment.DIRECTORY_DOWNLOADS,filename.replaceAll("[\\\\/:*?\"<>|]","_"));
            manager.enqueue(req);toast("فایل د ښکته کېدو لپاره ولېږل شو.");
        }catch(Exception e){toast("فایل ښکته نه شو.");}
    }

    private void openUrl(String url){
        if(url==null||!url.startsWith("https://")){toast("د فایل یا پاڼې لینک ناسم دی.");return;}
        Intent intent=new Intent(Intent.ACTION_VIEW,Uri.parse(url));
        try{startActivity(intent);}catch(ActivityNotFoundException e){toast("د دې فایل پرانیستلو وسیله نشته.");}
    }

    private void loading(boolean show){
        if(show){Toast.makeText(this,"له وېب‌سایټ سره نښلي...",Toast.LENGTH_SHORT).show();}
    }
    private void hideKeyboard(){
        try{((InputMethodManager)getSystemService(INPUT_METHOD_SERVICE)).hideSoftInputFromWindow(root.getWindowToken(),0);}catch(Exception ignored){}
    }
    private void toast(String message){Toast.makeText(this,message,Toast.LENGTH_SHORT).show();}
    private void showError(String title,String message){new AlertDialog.Builder(this).setTitle(title).setMessage(message).setPositiveButton("سمه ده",null).show();}

    @Override public void onBackPressed(){
        if(drawerOpen){closeDrawer();return;}
        if(!"home".equals(currentScreen)&&!"login".equals(currentScreen)){navigate("home");return;}
        long now=System.currentTimeMillis();
        if(now-lastBackPress<2000L){finish();return;}
        lastBackPress=now;toast("د اپ بندولو لپاره یو ځل بیا د بېرته تګ تڼۍ کېکاږئ.");
    }

    @Override protected void onDestroy(){io.shutdownNow();super.onDestroy();}
}
