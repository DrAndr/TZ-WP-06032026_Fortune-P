#!/bin/bash
set -e

echo "Checking if DB is ready >>"

DB="$WORDPRESS_DB_HOST"
HOST="${DB%%:*}"
PORT="${DB##*:}"

if [[ "$HOST" == "$PORT" ]]; then
  PORT=3306
fi

MAX_TRIES=30
i=0

until mysql -h"$HOST" -P"$PORT" \
            -u"$WORDPRESS_DB_USER" \
            -p"$WORDPRESS_DB_PASSWORD" \
            --ssl=0 \
            "$WORDPRESS_DB_NAME" -e "SELECT 1" >/dev/null 2>&1
do
  i=$((i+1))
  if [ "$i" -ge "$MAX_TRIES" ]; then
    echo "DB connection failed after $MAX_TRIES attempts."
    exit 1
  fi
  echo "Waiting for DB... (attempt $i/$MAX_TRIES)"
  sleep 2
done

echo "DB is ready."

cd /var/www/html

# Проверяем, есть ли базовые файлы WordPress
if [ ! -f "wp-config.php" ]; then
  echo "WordPress files not found, downloading WordPress core..."
  
  if [ -d "/usr/src/wordpress" ]; then
    cp -rp /usr/src/wordpress/. /var/www/html/
  fi
fi

# Создаем wp-config.php если его нет
if [ ! -f "wp-config.php" ]; then
  echo "Creating wp-config.php..."
  wp config create \
    --dbname="$WORDPRESS_DB_NAME" \
    --dbuser="$WORDPRESS_DB_USER" \
    --dbpass="$WORDPRESS_DB_PASSWORD" \
    --dbhost="$WORDPRESS_DB_HOST" \
    --allow-root
fi

# Устанавливаем правильные права
echo "Setting permissions..."
chown -R www-data:www-data /var/www/html

if ! wp core is-installed --allow-root 2>/dev/null; then
  echo "Setting up WordPress initial data >>"

  wp core install \
    --url="http://localhost:8080" \
    --title="Doctors blog" \
    --admin_user="admin" \
    --admin_password="admin" \
    --admin_email="admin@example.com" \
    --skip-email \
    --allow-root

  echo "Importing default database >>"

  # Новый путь к SQL файлу
  SQL_FILE_PATH="/docker-init/init.sql"
  if [[ -f "$SQL_FILE_PATH" && -s "$SQL_FILE_PATH" ]]; then
    if grep -iqE 'CREATE|INSERT|ALTER|UPDATE|DELETE' "$SQL_FILE_PATH"; then
      wp db import "$SQL_FILE_PATH" --allow-root
      echo "Database imported successfully"
    else
      echo "Invalid SQL file - no SQL commands found"
    fi
  else
    echo "SQL file not found or empty: $SQL_FILE_PATH"
  fi

  wp option update blogdescription "DEV environment" --allow-root
  wp rewrite flush --hard --allow-root

  echo "WordPress installation completed"
else
  echo "WordPress already installed, skipping initial setup"
fi

exec "$@"