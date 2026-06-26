web: php artisan migrate --force && php artisan db:seed --force && (php artisan storage:link 2>/dev/null || true) && php artisan optimize && php -S 0.0.0.0:$PORT -t public
