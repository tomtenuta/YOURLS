# Pin the YOURLS core to the version the production DB is provisioned for.
# `:latest` is non-reproducible: pulling a newer core than the DB flips the site
# into upgrade-required mode (307 -> /admin/upgrade.php on every request). Bump this
# tag deliberately alongside a planned DB upgrade, never implicitly via `:latest`.
FROM ghcr.io/yourls/yourls:1.10.2

# Copy public front page and make it the default index
COPY index-custom.php /var/www/html/index.php

COPY 404.php /var/www/html/404.php

COPY user/ /var/www/html/user/

# COPY user/plugins/branding/plugin.php /var/www/html/user/plugins/branding/plugin.php

# COPY user/logo.svg /var/www/html/user/logo.svg
# COPY user/logo.png /var/www/html/user/logo.png
# COPY user/favicon.svg /var/www/html/user/favicon.svg