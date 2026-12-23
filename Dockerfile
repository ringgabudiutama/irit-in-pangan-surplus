# Irit.in di Vercel (Container Runtime) / hosting Docker lain.
# FrankenPHP = PHP + web server Caddy dalam satu program.
FROM dunglas/frankenphp:1-php8.4-alpine

RUN install-php-extensions pdo_pgsql gd \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "upload_max_filesize=4M\npost_max_size=8M\nmemory_limit=256M\nexpose_php=Off\n" > "$PHP_INI_DIR/conf.d/iritin.ini"

WORKDIR /app
COPY . /app
COPY Caddyfile /etc/caddy/Caddyfile

# Vercel mengarahkan permintaan ke port 80 (atau ke PORT bila diatur)
ENV PORT=80 APP_DEBUG=0
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
