Langkah - langkah dalam menjalankan projek diantaranya:

1. Untuk menjalankan nginx dengan config:
``` nginx -c /var/www/html/chat-app-with-php/etc/nginx.conf ```
atau masuk di dalam projek:
``` nginx -p . -c etc/nginx.conf ```
dan reload aplikasi
``` nginx -p . -c etc/nginx.conf -s reload```
2. PHP-FPM
``` php-fpm8.4 -y etc/php-fpm.conf ```
3. start  websocket server:
``` php bin/server.php ```
4. akses aplikasi di : http://localhost:4000

Atau restart semua layanan:

``` pkill nginx; pkill php-fpm; ```
``` pkill -f "php bin/server.php" ```
``` nginx -p /var/www/html/chat-app-with-php -c etc/nginx.conf ```
``` php-fpm8.4 -y /var/www/html/chat-app-with-php/etc/php-fpm.conf ```
``` php /var/www/html/chat-app-with-php/bin/server.php & ```