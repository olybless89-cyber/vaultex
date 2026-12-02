FROM php:8.3-apache

# PHP extensions: pdo_sqlite (DB) needs the SQLite dev headers; enable mod_rewrite
RUN apt-get update \
 && apt-get install -y --no-install-recommends libsqlite3-dev \
 && docker-php-ext-install pdo pdo_sqlite \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# Apache: serve from /var/www/html/public and allow .htaccess overrides
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/vaultex.conf \
 && a2enconf vaultex

# App source
COPY . /var/www/html

# Persistent data dir (Render disk mounts at /var/data); fallback perms for local
RUN mkdir -p /var/data && chown -R www-data:www-data /var/www/html /var/data
ENV VAULTEX_DATA_DIR=/var/data

# Render provides $PORT; make Apache listen on it
RUN sed -ri 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -ri 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf
ENV PORT=80
EXPOSE 80

CMD ["sh","-c","apache2-foreground"]
