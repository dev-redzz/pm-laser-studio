FROM php:8.3-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev \
 && docker-php-ext-configure gd --with-jpeg --with-webp \
 && docker-php-ext-install -j"$(nproc)" pdo_mysql gd exif \
 && rm -rf /var/lib/apt/lists/*

RUN (a2dismod -f mpm_event mpm_worker || true) \
 && a2enmod mpm_prefork rewrite headers expires deflate remoteip \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && printf 'ServerName localhost\nServerTokens Prod\nServerSignature Off\nRemoteIPHeader X-Forwarded-For\nRemoteIPTrustedProxy 10.0.0.0/8 100.64.0.0/10 172.16.0.0/12 192.168.0.0/16\n' > /etc/apache2/conf-enabled/pmlaser.conf

RUN printf 'expose_php=Off\ndisplay_errors=Off\nlog_errors=On\nerror_log=/dev/stderr\nupload_max_filesize=20M\npost_max_size=160M\nmax_file_uploads=20\nmax_execution_time=120\nmemory_limit=256M\nsession.cookie_httponly=1\ndate.timezone=America/Sao_Paulo\nopcache.enable=1\n' > /usr/local/etc/php/conf.d/pmlaser.ini

RUN docker-php-ext-enable opcache

COPY . /var/www/html/
COPY uploads/.htaccess /opt/pmlaser/uploads.htaccess
RUN chmod +x /var/www/html/docker/entrypoint.sh \
 && rm -rf /var/www/html/uploads/*/*.jpg \
 && chown -R www-data:www-data /var/www/html

CMD ["/var/www/html/docker/entrypoint.sh"]
