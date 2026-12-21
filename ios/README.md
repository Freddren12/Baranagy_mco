# iPhone and iPad access

The barangay portal is available as a Safari home-screen web app. It uses the existing Laravel site and the same resident and official accounts; there is no separate iOS database or login.

## Install on an iPhone

1. Start Apache and MySQL on the XAMPP PC.
2. Connect the iPhone and PC to the same Wi-Fi network.
3. Find the PC's IPv4 address with `ipconfig`.
4. In Safari on the iPhone, open the Laravel site using the PC address. For XAMPP's Apache, the URL is usually `http://<PC-IP>/barangay-laravel/public`. If using `php artisan serve`, run `php artisan serve --host=0.0.0.0 --port=8000` first and open `http://<PC-IP>:8000`.
5. In Safari, tap **Share**, choose **Add to Home Screen**, enable **Open as Web App**, and tap **Add**.

The website stays hosted on the XAMPP PC, so keep it running and allow Apache through Windows Firewall on the private network. The home-screen app uses the saved page origin and requires the iPhone to remain connected to that server. Public internet use requires hosting the site on a domain with HTTPS.

If **Add to Home Screen** is missing in Safari, scroll through Share actions or add it from **Edit Actions**.
