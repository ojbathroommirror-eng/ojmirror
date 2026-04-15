# MirrorCraft WordPress Local Setup

This project contains a local Docker-based WordPress environment and a custom theme scaffold at `wp-content/themes/mirrorcraft`.

## Quick start

1. Copy the environment template:

```bash
cp .env.example .env
```

2. Start WordPress and MariaDB:

```bash
docker compose up -d
```

3. Open the site:

`http://localhost:8080`

4. Complete the WordPress installer in the browser.

5. In the WordPress admin:

- Activate the `MirrorCraft` theme
- Install and activate `Advanced Custom Fields`
- Create pages such as `Home`, `About`, `Products`, `Applications`, and `Contact`
- Set `Home` as the static front page
- Assign the included page templates where needed

## Included theme templates

- Front page: homepage sections with editable ACF fields
- About Page template
- Products Page template
- Applications Page template
- Contact Page template
- Product Category Page template

## Recommended page setup

- `Home` using the default front page
- `About` using `About Page`
- `Products` using `Products Page`
- `Applications` using `Applications Page`
- `Contact` using `Contact Page`
- Product category pages using `Product Category Page`

## ACF-backed editing

The theme registers local ACF field groups in `wp-content/themes/mirrorcraft/inc/acf-fields.php`.

After ACF is activated, you will get:

- Homepage content fields
- About page content fields
- Products page content fields
- Applications page content fields
- Contact page content fields
- Site Settings for footer/contact information

## Useful commands

Start services:

```bash
docker compose up -d
```

Stop services:

```bash
docker compose down
```

View logs:

```bash
docker compose logs -f
```

## Production deployment for `www.ojmirror.com`

This repo now also includes a production-oriented setup using Docker + Caddy:

- Production compose file: `docker-compose.production.yml`
- Caddy HTTPS config: `infra/Caddyfile`
- Production env template: `.env.production.example`

### 1. Prepare DNS

At your domain provider, point the domain to your server:

- `A` record for `@` -> your server public IP
- `CNAME` record for `www` -> `ojmirror.com`

The production config treats `https://www.ojmirror.com` as the primary site and redirects `ojmirror.com` to `www.ojmirror.com`.

### 2. Prepare the server

On your Linux server:

```bash
git clone <your-repo-url>
cd "New project 4"
cp .env.production.example .env
```

Edit `.env` and set:

- `LETSENCRYPT_EMAIL`
- `WORDPRESS_DB_PASSWORD`
- `MARIADB_ROOT_PASSWORD`

### 3. Start the production stack

```bash
docker compose -f docker-compose.production.yml --env-file .env up -d
```

This stack will:

- run MariaDB
- run WordPress
- expose ports `80` and `443`
- automatically issue HTTPS certificates through Caddy
- force WordPress to use `https://www.ojmirror.com`

### 4. Open the site

After DNS finishes propagating, open:

`https://www.ojmirror.com`

### 5. Notes

- Make sure ports `80` and `443` are open in your server firewall and cloud security group.
- If this is the first deployment, complete the WordPress installer in the browser after the containers start.
- If you previously installed WordPress on another URL, update `home` and `siteurl` to `https://www.ojmirror.com` before going live.
