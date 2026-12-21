package ph.gov.gandara.tambongan;

import android.app.Activity;
import android.app.AlertDialog;
import android.content.Intent;
import android.content.SharedPreferences;
import android.graphics.Color;
import android.net.Uri;
import android.os.Bundle;
import android.view.Gravity;
import android.view.View;
import android.webkit.CookieManager;
import android.webkit.ValueCallback;
import android.webkit.WebChromeClient;
import android.webkit.WebResourceRequest;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.webkit.WebViewClient;
import android.widget.Button;
import android.widget.EditText;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;

public class MainActivity extends Activity {
    private static final String PREFS = "barangay_app";
    private static final String SERVER_KEY = "server_url";
    private static final int PICK_FILE = 1001;
    private WebView webView;
    private ProgressBar progress;
    private TextView status;
    private ValueCallback<Uri[]> fileCallback;
    private SharedPreferences preferences;
    private String baseUrl = "";

    @Override
    protected void onCreate(Bundle state) {
        super.onCreate(state);
        getWindow().setStatusBarColor(Color.rgb(16, 55, 44));
        getWindow().setNavigationBarColor(Color.rgb(16, 55, 44));
        preferences = getSharedPreferences(PREFS, MODE_PRIVATE);
        baseUrl = preferences.getString(SERVER_KEY, "");
        buildScreen();
        if (baseUrl.isEmpty()) configureServer(true); else loadHome();
    }

    private void buildScreen() {
        LinearLayout root = new LinearLayout(this);
        root.setOrientation(LinearLayout.VERTICAL);
        root.setBackgroundColor(Color.rgb(247, 245, 239));
        LinearLayout toolbar = new LinearLayout(this);
        toolbar.setGravity(Gravity.CENTER_VERTICAL);
        toolbar.setPadding(dp(16), dp(8), dp(12), dp(8));
        toolbar.setBackgroundColor(Color.rgb(16, 55, 44));
        TextView title = new TextView(this);
        title.setText("T   Barangay Tambongan");
        title.setTextColor(Color.WHITE);
        title.setTextSize(16);
        title.setTypeface(null, 1);
        toolbar.addView(title, new LinearLayout.LayoutParams(0, dp(48), 1));
        Button serverButton = new Button(this);
        serverButton.setText("Server");
        serverButton.setTextSize(12);
        serverButton.setTextColor(Color.WHITE);
        serverButton.setBackgroundTintList(android.content.res.ColorStateList.valueOf(Color.rgb(39, 99, 77)));
        serverButton.setOnClickListener(v -> configureServer(false));
        toolbar.addView(serverButton);
        root.addView(toolbar);
        progress = new ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal);
        progress.setMax(100);
        progress.setProgressTintList(android.content.res.ColorStateList.valueOf(Color.rgb(217, 164, 65)));
        root.addView(progress, new LinearLayout.LayoutParams(-1, dp(3)));

        webView = new WebView(this);
        WebSettings settings = webView.getSettings();
        settings.setJavaScriptEnabled(true);
        settings.setDomStorageEnabled(true);
        settings.setAllowFileAccess(false);
        settings.setLoadWithOverviewMode(true);
        settings.setUseWideViewPort(true);
        CookieManager.getInstance().setAcceptCookie(true);
        CookieManager.getInstance().setAcceptThirdPartyCookies(webView, true);
        webView.setWebViewClient(new WebViewClient() {
            @Override
            public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                Uri uri = request.getUrl();
                Uri site = Uri.parse(baseUrl);
                if (uri.getHost() != null && uri.getHost().equalsIgnoreCase(site.getHost())) return false;
                if ("http".equals(uri.getScheme()) || "https".equals(uri.getScheme())) {
                    startActivity(new Intent(Intent.ACTION_VIEW, uri));
                }
                return true;
            }
            @Override
            public void onReceivedError(WebView view, WebResourceRequest request, android.webkit.WebResourceError error) {
                if (request.isForMainFrame()) showStatus("Can't reach the barangay portal. Check XAMPP and Wi-Fi, then tap here to retry.", true);
            }
            @Override
            public void onPageFinished(WebView view, String url) { status.setVisibility(View.GONE); }
        });
        webView.setWebChromeClient(new WebChromeClient() {
            @Override
            public void onProgressChanged(WebView view, int value) {
                progress.setProgress(value);
                progress.setVisibility(value >= 100 ? View.GONE : View.VISIBLE);
            }
            @Override
            public boolean onShowFileChooser(WebView view, ValueCallback<Uri[]> callback, FileChooserParams params) {
                if (fileCallback != null) fileCallback.onReceiveValue(null);
                fileCallback = callback;
                try { startActivityForResult(params.createIntent(), PICK_FILE); }
                catch (Exception e) { fileCallback = null; return false; }
                return true;
            }
        });
        root.addView(webView, new LinearLayout.LayoutParams(-1, 0, 1));
        status = new TextView(this);
        status.setGravity(Gravity.CENTER);
        status.setPadding(dp(24), dp(28), dp(24), dp(28));
        status.setTextColor(Color.rgb(38, 51, 46));
        status.setTextSize(15);
        status.setVisibility(View.GONE);
        root.addView(status);
        setContentView(root);
    }

    private void loadHome() {
        String normalized = normalizeUrl(baseUrl);
        if (normalized == null) { configureServer(true); return; }
        baseUrl = normalized;
        webView.loadUrl(baseUrl);
    }

    private void configureServer(boolean firstRun) {
        EditText input = new EditText(this);
        input.setSingleLine(true);
        input.setHint("http://192.168.1.10/barangay-laravel/public");
        input.setInputType(android.text.InputType.TYPE_CLASS_TEXT | android.text.InputType.TYPE_TEXT_VARIATION_URI);
        if (!baseUrl.isEmpty()) input.setText(baseUrl);
        new AlertDialog.Builder(this)
            .setTitle("Connect to your barangay portal")
            .setMessage("Enter the website address served by XAMPP. On a phone, use your computer's Wi-Fi IP address—not localhost.")
            .setView(input)
            .setCancelable(!firstRun)
            .setPositiveButton("Connect", (dialog, which) -> {
                String value = normalizeUrl(input.getText().toString().trim());
                if (value == null) {
                    new AlertDialog.Builder(this).setMessage("Enter a valid address beginning with http:// or https://.").setPositiveButton("OK", (d, w) -> configureServer(firstRun)).show();
                    return;
                }
                baseUrl = value;
                preferences.edit().putString(SERVER_KEY, baseUrl).apply();
                status.setVisibility(View.GONE);
                webView.loadUrl(baseUrl);
            })
            .setNegativeButton(firstRun ? "Use emulator default" : "Cancel", (dialog, which) -> {
                if (firstRun) {
                    baseUrl = "http://10.0.2.2:8000";
                    preferences.edit().putString(SERVER_KEY, baseUrl).apply();
                    loadHome();
                }
            }).show();
    }

    private String normalizeUrl(String value) {
        if (value == null) return null;
        value = value.trim();
        if (!value.startsWith("http://") && !value.startsWith("https://")) return null;
        Uri uri = Uri.parse(value);
        if (uri.getHost() == null) return null;
        while (value.endsWith("/")) value = value.substring(0, value.length() - 1);
        return value;
    }

    private void showStatus(String message, boolean retry) {
        status.setText(message + (retry ? "\n\nTap here to retry or change the server address." : ""));
        status.setVisibility(View.VISIBLE);
        if (retry) status.setOnClickListener(v -> new AlertDialog.Builder(this)
            .setItems(new String[]{"Retry", "Change server"}, (dialog, which) -> {
                if (which == 0) loadHome(); else configureServer(false);
            }).show());
    }

    @Override
    protected void onActivityResult(int requestCode, int resultCode, Intent data) {
        super.onActivityResult(requestCode, resultCode, data);
        if (requestCode == PICK_FILE && fileCallback != null) {
            fileCallback.onReceiveValue(WebChromeClient.FileChooserParams.parseResult(resultCode, data));
            fileCallback = null;
        }
    }

    @Override
    public void onBackPressed() {
        if (webView != null && webView.canGoBack()) webView.goBack(); else super.onBackPressed();
    }

    @Override
    protected void onDestroy() {
        if (webView != null) { webView.stopLoading(); webView.destroy(); }
        super.onDestroy();
    }

    private int dp(int value) { return (int) (value * getResources().getDisplayMetrics().density + 0.5f); }
}
