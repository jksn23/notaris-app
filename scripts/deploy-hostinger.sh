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

# Restrict every remote operation to one Hostinger domain directory.
if [[ ! "$HOSTINGER_DEPLOY_PATH" =~ ^/home/[A-Za-z0-9._-]+/domains/[A-Za-z0-9.-]+$ ]]; then
    echo "HOSTINGER_DEPLOY_PATH must be an absolute Hostinger domain path." >&2
    echo "Expected: /home/u123456789/domains/example.com" >&2
    exit 1
fi

HOSTINGER_PHP_BIN="${HOSTINGER_PHP_BIN:-php}"
if [[ ! "$HOSTINGER_PHP_BIN" =~ ^(/[A-Za-z0-9._+-]+)+$|^php$ ]]; then
    echo "HOSTINGER_PHP_BIN is invalid." >&2
    exit 1
fi

release_suffix="${GITHUB_SHA:-$(date -u +%Y%m%d%H%M%S)}"
release_suffix="${release_suffix:0:12}"
if [[ ! "$release_suffix" =~ ^[A-Za-z0-9._-]+$ ]]; then
    echo "Release identifier contains unsupported characters." >&2
    exit 1
fi

RELEASE_NAME="notaris-app-${release_suffix}"
RELEASE_PATH="$HOSTINGER_DEPLOY_PATH/releases/$RELEASE_NAME"
SSH_TARGET="${HOSTINGER_SSH_USER}@${HOSTINGER_SSH_HOST}"
SSH_OPTIONS=(-p "$HOSTINGER_SSH_PORT" -o BatchMode=yes -o StrictHostKeyChecking=yes)

echo "Checking the atomic deployment layout..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
    "test -d '$HOSTINGER_DEPLOY_PATH/public_html' && test -d '$HOSTINGER_DEPLOY_PATH/releases' && test -L '$HOSTINGER_DEPLOY_PATH/application' && { test -f '$HOSTINGER_DEPLOY_PATH/shared/.env' || test -f '$HOSTINGER_DEPLOY_PATH/application/.env'; } && command -v rsync >/dev/null"

maintenance_enabled=0
restore_remote_application() {
    if (( maintenance_enabled == 1 )); then
        ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
            "if test -f '$HOSTINGER_DEPLOY_PATH/application/artisan'; then cd '$HOSTINGER_DEPLOY_PATH/application' && '$HOSTINGER_PHP_BIN' artisan up; fi" || true
    fi
}
trap restore_remote_application EXIT

echo "Enabling Laravel maintenance mode..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
    "cd '$HOSTINGER_DEPLOY_PATH/application' && '$HOSTINGER_PHP_BIN' artisan down --retry=60"
maintenance_enabled=1

echo "Creating release $RELEASE_NAME..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" \
    "test ! -e '$RELEASE_PATH' && mkdir -p '$RELEASE_PATH'"

echo "Uploading application files..."
rsync -az \
    -e "ssh -p $HOSTINGER_SSH_PORT -o BatchMode=yes -o StrictHostKeyChecking=yes" \
    --exclude='.env' \
    --exclude='public/storage' \
    "$SOURCE_DIR/" "$SSH_TARGET:$RELEASE_PATH/"

echo "Preparing and activating the release..."
ssh "${SSH_OPTIONS[@]}" "$SSH_TARGET" bash -s -- \
    "$HOSTINGER_DEPLOY_PATH" "$RELEASE_PATH" "$HOSTINGER_PHP_BIN" <<'REMOTE_SCRIPT'
set -Eeuo pipefail

deploy_path="$1"
release_path="$2"
php_bin="$3"
shared_path="$deploy_path/shared"
public_path="$deploy_path/public_html"

test -f "$release_path/artisan"
test -f "$release_path/vendor/autoload.php"
test -f "$public_path/index.php"
grep -q '../application/vendor/autoload.php' "$public_path/index.php"

mkdir -p \
    "$shared_path/storage/app/private" \
    "$shared_path/storage/app/public" \
    "$shared_path/storage/framework/cache/data" \
    "$shared_path/storage/framework/sessions" \
    "$shared_path/storage/framework/testing" \
    "$shared_path/storage/framework/views" \
    "$shared_path/storage/logs"

if [[ ! -f "$shared_path/.env" ]]; then
    cp -p "$deploy_path/application/.env" "$shared_path/.env"
fi
chmod 600 "$shared_path/.env"

if [[ -d "$release_path/storage" && ! -L "$release_path/storage" ]]; then
    mv "$release_path/storage" "$release_path/storage-template"
fi
ln -sfn "$shared_path/.env" "$release_path/.env"
ln -sfn "$shared_path/storage" "$release_path/storage"
chmod -R u+rwX "$shared_path/storage" "$release_path/bootstrap/cache"

cd "$release_path"
"$php_bin" artisan optimize:clear
"$php_bin" artisan migrate --force
"$php_bin" artisan config:cache
"$php_bin" artisan route:cache
"$php_bin" artisan view:cache

rsync -a --delete \
    --exclude='index.php' \
    --exclude='storage' \
    "$release_path/public/" "$public_path/"

if [[ -e "$public_path/storage" && ! -L "$public_path/storage" ]]; then
    echo "public_html/storage exists but is not a symlink." >&2
    exit 1
fi
ln -sfn "$shared_path/storage/app/public" "$public_path/storage"

ln -sfn "$release_path" "$deploy_path/application.next"
mv -Tf "$deploy_path/application.next" "$deploy_path/application"

cd "$deploy_path/application"
"$php_bin" artisan up

echo "Release activated: $release_path"
REMOTE_SCRIPT

maintenance_enabled=0
trap - EXIT

echo "Deployment completed successfully."
