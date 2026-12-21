FROM php:8.2-apache

# Use production PHP settings with output buffering enabled (so PHP sessions/redirects
# work cleanly without modifying existing PHP files) and a writable session directory
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "output_buffering = 4096\nsession.save_path = /tmp\n" > "$PHP_INI_DIR/conf.d/app.ini"

# Copy project files into Apache's public web root
COPY --chown=www-data:www-data . /var/www/html/

# Default port for Render (automatically overridden if Render sets PORT)
ENV PORT=10000
EXPOSE 10000

# Configure Apache to listen on Render's PORT environment variable and start Apache
CMD ["sh", "-c", "sed -E -i \"s/^Listen [0-9]+$/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -E -i \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
