#!/bin/sh

# Read secrets and export as env vars for Laravel
if [ -f /run/secrets/app_key ]; then
  export APP_KEY=$(cat /run/secrets/app_key)
fi

if [ -f /run/secrets/db_password ]; then
  export DB_PASSWORD=$(cat /run/secrets/db_password)
fi

exec "$@"
