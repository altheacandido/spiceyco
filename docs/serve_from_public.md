Local server / serving from the public directory

When running this project locally under XAMPP/Apache make sure your webserver serves the `public/` folder as the document root. If you open the app from the project root (for example `http://localhost/ITELEC3C/labact1/`) you may see 404s for static assets because the correct path is under `public/`.

Recommended options:

-   Serve directly from the public folder in the browser:

    http://localhost/ITELEC3C/labact1/public

-   (Preferred) Create an Apache virtual host pointing to the project's `public/` folder. See `scripts/apache_vhost.conf.example` for an example vhost and add an hosts entry such as `127.0.0.1 labact1.test`.

Quick checklist:

-   Ensure `public/images/...` contains your uploaded images.
-   Restart Apache after adding a vhost or changing the hosts file.
-   If you cannot change the server, the views include a fallback that tries `asset('public/your/path')` when the file isn't found under the public path.

Apache vhost quick steps (Windows / XAMPP):

1. Copy `scripts/apache_vhost.conf.example` into your Apache vhosts configuration (usually `C:/xampp/apache/conf/extra/httpd-vhosts.conf`) or load it separately.
2. Add `127.0.0.1 labact1.test` to `C:/Windows/System32/drivers/etc/hosts` (requires admin).
3. Restart Apache and visit `http://labact1.test/`.

If you want, I can also update the Blade views to always prepend `public/` as a fallback (I already added a runtime fallback to `resources/views/admin/orders.blade.php`).
