#!/usr/bin/env bash

set -Eeuo pipefail

SOURCE_DIR="${1:-.}"

required_variables=(
    HOSTINGER_SSH_HOST
    HOSTINGER_SSH_PORT
    HOSTINGER_SSH_USER
    HOSTINGER_DEPLOY_PATH
)

for variable_name in "${required_variables[@]}"; do
    if [[ -z "${!variable_name:-}" ]]; then
        echo "Required variable ${variable_name} is not set." >&2
        exit 1
    fi
done

if [[ ! -d "$SOURCE_DIR" || ! -f "$SOURCE_DIR/artisan" ]]; then
    echo "Deployment source does not contain a Laravel application: $SOURCE_DIR" >&2
    exit 1
fi

if [[ ! "$HOSTINGER_SSH_PORT" =~ ^[0-9]{1,5}$ ]] || (( HOSTINGER_SSH_PORT < 1 || HOSTINGER_SSH_PORT > 65535 )); then
    echo "HOSTINGER_SSH_PORT is invalid." >&2
    exit 1
fi

if [[ ! "$HOSTINGER_SSH_HOST" =~ ^[A-Za-z0-9.-]+$ ]] || [[ ! "$HOSTINGER_SSH_USER" =~ ^[A-Za-z0-9._-]+$ ]]; then
    echo "SSH host or user contains unsupported characters." >&2
    exit 1
fi

# The restrictive path check protects rsync --delete from a broad or accidental target.
if [[ ! "$HOSTINGER_DEPLOY_PATH" =~ ^/home/[A-Za-z0-9._-]+/domains/[A-Za-z0-9.-]+/public_html$ ]]; then
    echo "HOSTINGER_DEPLOY_PATH must be an absolute Hostinger public_html path." >&2
    echo "Expected: /home/u123456789/domains/example.com/public_html" >&2
    exit 1
fi

HOSTINGER_PHP_BIN="${HOSTINGER_PHP_BIN:-php}"
if [[ ! "$HOSTINGER_PHP_BIN" =~ ^(/[A-Za-z0-9._+-]+)+$|^php$ ]]; then
    echo "HOSTINGER_PHP_BIN is invalid." >&2
    exit 1
fi

SSH_TARGET="${HOSTINGER_SSH_USER}@${HOSTINGER_SSH_HOST}"
SSH_OPTIONS=(-p "$HOSTINGER_SSH_PORT" -o BatchMode=yes -o StrictHostKeyChecking=yes)

echo "Checking the configured production directory..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
    "test -d '$HOSTINGER_DEPLOY_PATH' && test -f '$HOSTINGER_DEPLOY_PATH/.env'"

maintenance_enabled=0
restore_remote_application() {
    if (( maintenance_enabled == 1 )); then
        ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
            "if test -f '$HOSTINGER_DEPLOY_PATH/artisan'; then cd '$HOSTINGER_DEPLOY_PATH' && '$HOSTINGER_PHP_BIN' artisan up; fi" || true
    fi
}
trap restore_remote_application EXIT

echo "Enabling Laravel maintenance mode..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
    "if test -f '$HOSTINGER_DEPLOY_PATH/artisan'; then cd '$HOSTINGER_DEPLOY_PATH' && '$HOSTINGER_PHP_BIN' artisan down --retry=60; fi"
maintenance_enabled=1

echo "Uploading application files..."
rsync -az --delete-delay \
    -e "ssh -p $HOSTINGER_SSH_PORT -o BatchMode=yes -o StrictHostKeyChecking=yes" \
    --exclude='.env' \
    --exclude='public/storage' \
    --exclude='storage/app/public/***' \
    --exclude='storage/framework/cache/data/***' \
    --exclude='storage/framework/sessions/***' \
    --exclude='storage/framework/views/***' \
    --exclude='storage/logs/***' \
    "$SOURCE_DIR/" "$SSH_TARGET:$HOSTINGER_DEPLOY_PATH/"

echo "Running Laravel production tasks..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" bash -s -- "$HOSTINGER_DEPLOY_PATH" "$HOSTINGER_PHP_BIN" <<'REMOTE_SCRIPT'
set -Eeuo pipefail

deploy_path="$1"
php_bin="$2"

cd "$deploy_path"
test -f .env
test -f artisan

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chmod -R u+rwX storage bootstrap/cache

maintenance_enabled=0
restore_application() {
    if (( maintenance_enabled == 1 )); then
        "$php_bin" artisan up || true
    fi
}
trap restore_application EXIT

maintenance_enabled=1

"$php_bin" artisan optimize:clear
"$php_bin" artisan migrate --force
if [[ ! -e public/storage && ! -L public/storage ]]; then
    "$php_bin" artisan storage:link
fi
"$php_bin" artisan config:cache
"$php_bin" artisan route:cache
"$php_bin" artisan view:cache
"$php_bin" artisan up

maintenance_enabled=0
trap - EXIT

echo "Deployment completed successfully."
REMOTE_SCRIPT

maintenance_enabled=0
trap - EXIT
