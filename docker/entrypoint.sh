#!/bin/bash
set -e

echo "Checking is DB ready >>"

DB="$WORDPRESS_DB_HOST"   # db:3306

# Split by ":" on real host and port
HOST="${DB%%:*}" # before colon ":" is host
PORT="${DB##*:}" # after colon ":" is port

# if thra no colon ":", use default 3306
if [[ "$HOST" == "$PORT" ]]; then
  PORT=3306
fi

until mysql -h"$HOST" -P"$PORT" \
            -u"$WORDPRESS_DB_USER" \
            -p"$WORDPRESS_DB_PASSWORD" \
            --ssl=0 \
            "$WORDPRESS_DB_NAME" -e "SELECT 1" >/dev/null 2>&1
do
  MAX_TRIES=10
  i=$((i+1))
  if [ "$i" -ge "$MAX_TRIES" ]; then
    echo "CheckingDB TRIES: $i of $MAX_TRIES."
    exit 1
  fi
  echo "Waiting DB..."
  sleep 2
done

echo "DB is ready."

cd /var/www/html # go to WP directory for wp-cli runs

if ! wp core is-installed --allow-root; then # check if WP is installed, if not then install it, else skip
  echo "SetUp WordPress initial data >>"

  wp core install \
    --url="http://localhost:8080" \
    --title="Doctors blog" \
    --admin_user="$ADMIN_USER" \
    --admin_password="$ADMIN_PASSWORD" \
    --admin_email="$ADMIN_EMAIL" \
    --skip-email \
    --allow-root

  echo "Run importing default DB >>"

  SQL_FILE_PATH="/var/www/html/init.sql"
  if [[ -f "$SQL_FILE_PATH" && -s "$SQL_FILE_PATH" ]]; then
    if grep -iqE 'CREATE|INSERT|ALTER|UPDATE|DELETE' "$SQL_FILE_PATH"; then
      wp db import "$SQL_FILE_PATH" --allow-root
    else
      echo "Invalid SQL file."
    fi
  fi

  wp option update blogdescription "DEV environment" --allow-root
  wp rewrite flush --hard --allow-root

  echo "New WordPress has been installed"
else
  echo "WordPress already installed, the initial DB wasn't imported"
fi

exec "$@"