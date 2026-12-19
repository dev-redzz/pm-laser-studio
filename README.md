# PM Laser Studio — site + painel

PHP 8.3 · MySQL · Apache · sem frameworks.

## Produção (Railway)

1. Railway → **New Project → Deploy from GitHub repo** → este repositório (o `Dockerfile` é detectado sozinho).
2. No projeto: **+ Create → Database → MySQL**.
3. No serviço do site → **Variables**, adicione:
   - `MYSQLHOST` = `${{MySQL.MYSQLHOST}}`
   - `MYSQLPORT` = `${{MySQL.MYSQLPORT}}`
   - `MYSQLDATABASE` = `${{MySQL.MYSQLDATABASE}}`
   - `MYSQLUSER` = `${{MySQL.MYSQLUSER}}`
   - `MYSQLPASSWORD` = `${{MySQL.MYSQLPASSWORD}}`
   - `ADMIN_PASSWORD` = senha forte do painel (usada só na primeira instalação)
   - `WHATSAPP` = número da loja com DDD (opcional, pode cadastrar no painel)
4. No serviço do site → **Settings → Volumes → Add Volume**, caminho `/var/www/html/uploads` (sem isso as fotos somem a cada deploy).
5. **Settings → Networking → Generate Domain** → o site fica em `https://xxxx.up.railway.app`.
6. Acesse `/admin` com usuário `admin` e a senha do `ADMIN_PASSWORD`.

O banco é criado automaticamente no primeiro deploy (`setup.php`). Deploys seguintes não apagam nada.

Domínio próprio: Settings → Networking → Custom Domain, aponte o CNAME no Registro.br e defina `SITE_URL=https://www.seudominio.com.br`.

## Local (XAMPP)

Copie a pasta para `htdocs`, importe `database.sql` no phpMyAdmin e abra `http://localhost/pmlaser`.
Painel: `admin` / `pmlaser@2026` (troque em Minha conta).

## Estrutura

```
index.php · produtos.php · produto.php · galeria.php · orcamento.php
sitemap.php (sitemap.xml) · robots.php (robots.txt)
includes/   conexão, helpers, segurança, cabeçalho, rodapé
admin/      painel protegido por login
database/   schema usado no deploy
docker/     entrypoint do container
uploads/    fotos do painel e artes dos clientes (volume em produção)
```
