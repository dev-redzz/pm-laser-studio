#!/bin/sh
set -e
PORT="${PORT:-8080}"
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
[ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod mpm_prefork >/dev/null
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

U=/var/www/html/uploads
mkdir -p $U/produtos $U/galeria $U/categorias $U/site $U/solicitacoes
cp /opt/pmlaser/uploads.htaccess $U/.htaccess
printf 'Require all denied\n' > $U/solicitacoes/.htaccess
chown -R www-data:www-data $U

php /var/www/html/setup.php || true
exec apache2-foreground
