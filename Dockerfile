# Pin the YOURLS core by IMMUTABLE DIGEST to the version the production DB is
# provisioned for (YOURLS_VERSION 1.10.2 / YOURLS_DB_VERSION 506). Pinning by tag is
# NOT safe here: the upstream `:latest` AND even `:1.10.2` tags resolve to a NEWER core
# (1.10.4 / DB 507), which flips the live site into upgrade-required mode
# (307 -> /admin/upgrade.php on every request) against the 1.10.2 DB. The digest below
# is the verified 1.10.2 image. Bump it ONLY alongside a planned, tested DB upgrade.
FROM ghcr.io/yourls/yourls@sha256:8f436495239369b6c00c970fd8ca371dab7f779bcc14c408f76e06d93f6fe73f

# Copy public front page and make it the default index
COPY index-custom.php /var/www/html/index.php

COPY 404.php /var/www/html/404.php

COPY user/ /var/www/html/user/

# COPY user/plugins/branding/plugin.php /var/www/html/user/plugins/branding/plugin.php

# COPY user/logo.svg /var/www/html/user/logo.svg
# COPY user/logo.png /var/www/html/user/logo.png
# COPY user/favicon.svg /var/www/html/user/favicon.svg