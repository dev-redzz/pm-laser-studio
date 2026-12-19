FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
 && a2dismod -f mpm_event mpm_worker 2>/dev/null; a2enmod mpm_prefork \
 && a2enmod rewrite headers expires deflate remoteip \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && printf 'ServerName localhost\nServerTokens Prod\nServerSignature Off\nRemoteIPHeader X-Forwarded-For\nRemoteIPTrustedProxy 10.0.0.0/8 100.64.0.0/10 172.16.0.0/12 192.168.0.0/16\n' > /etc/apache2/conf-enabled/pmlaser.conf \
 && printf 'expose_php=Off\ndisplay_errors=Off\nlog_errors=On\nerror_log=/dev/stderr\nupload_max_filesize=12M\npost_max_size=40M\nmax_file_uploads=20\nmemory_limit=256M\nsession.cookie_httponly=1\ndate.timezone=America/Sao_Paulo\nopcache.enable=1\n' > /usr/local/etc/php/conf.d/pmlaser.ini
RUN docker-php-ext-enable opcache

COPY . /var/www/html/
COPY uploads/.htaccess /opt/pmlaser/uploads.htaccess
RUN chmod +x /var/www/html/docker/entrypoint.sh \
 && rm -rf /var/www/html/uploads/*/*.jpg \
 && chown -R www-data:www-data /var/www/html

CMD ["/var/www/html/docker/entrypoint.sh"]
