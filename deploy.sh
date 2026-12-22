#!/usr/bin/env bash

set -Eeuo pipefail

# ==================================================
# ARDELIA KAROSERI - PRODUCTION DEPLOYMENT
# ==================================================

APP_DIR="/home/u801498047/domains/app.ard-karoseri.com/ardelia"
PUBLIC_DIR="/home/u801498047/domains/app.ard-karoseri.com/public_html"

PHP="/usr/bin/php"
COMPOSER="/usr/local/bin/composer"
GIT="/usr/bin/git"

BRANCH="main"

START_TIME=$(date +%s)
MAINTENANCE=0

# ==================================================
# ERROR HANDLER
# ==================================================

handle_error() {
    echo ""
    echo "=========================================="
    echo " DEPLOYMENT FAILED"
    echo "=========================================="

    if [ "$MAINTENANCE" -eq 1 ]; then
        echo "Website tetap dalam maintenance mode."
        echo "Periksa error sebelum menjalankan:"
        echo "php artisan up"
    fi

    exit 1
}

trap handle_error ERR

# ==================================================
# START DEPLOYMENT
# ==================================================

echo ""
echo "=========================================="
echo " ARDELIA KAROSERI - DEPLOYMENT"
echo "=========================================="
echo "Started: $(date '+%Y-%m-%d %H:%M:%S')"
echo ""

cd "$APP_DIR"

# ==================================================
# 1. VALIDATE PROJECT
# ==================================================

echo "[1/10] Validating project..."

if [ ! -f artisan ] || [ ! -f .env ]; then
    echo "ERROR: Laravel project not found."
    exit 1
fi

if [ ! -d "$PUBLIC_DIR" ]; then
    echo "ERROR: Public directory not found."
    exit 1
fi

if [ ! -f "$PUBLIC_DIR/index.php" ]; then
    echo "ERROR: Production index.php not found."
    exit 1
fi

if [ ! -L "$PUBLIC_DIR/storage" ]; then
    echo "ERROR: Storage link not found."
    exit 1
fi

if [ "$(readlink -f "$PUBLIC_DIR/storage")" != \
     "$(readlink -f "$APP_DIR/storage/app/public")" ]; then
    echo "ERROR: Invalid storage link."
    exit 1
fi

# ==================================================
# 2. CHECK GIT STATUS
# ==================================================

echo "[2/10] Checking Git status..."

if [ "$($GIT branch --show-current)" != "$BRANCH" ]; then
    echo "ERROR: Invalid Git branch."
    exit 1
fi

if [ -n "$($GIT status --porcelain)" ]; then
    echo "ERROR: Uncommitted changes detected."
    $GIT status --short
    exit 1
fi

if [ -f storage/framework/down ]; then
    echo "ERROR: Application already in maintenance mode."
    exit 1
fi

# ==================================================
# 3. FETCH UPDATE
# ==================================================

echo "[3/10] Fetching latest update..."

OLD_COMMIT=$($GIT rev-parse HEAD)

$GIT fetch origin "$BRANCH"

NEW_COMMIT=$($GIT rev-parse "origin/$BRANCH")

echo "Current commit : $OLD_COMMIT"
echo "Latest commit  : $NEW_COMMIT"

if ! $GIT merge-base --is-ancestor "$OLD_COMMIT" "$NEW_COMMIT"; then
    echo "ERROR: Branch cannot be fast-forwarded."
    exit 1
fi

echo ""
$GIT diff --stat "$OLD_COMMIT" "$NEW_COMMIT"
echo ""

# ==================================================
# 4. MAINTENANCE MODE
# ==================================================

echo "[4/10] Enabling maintenance mode..."

$PHP artisan down --retry=60

MAINTENANCE=1

# ==================================================
# 5. UPDATE SOURCE CODE
# ==================================================

echo "[5/10] Updating source code..."

$GIT merge --ff-only "$NEW_COMMIT"

# ==================================================
# 6. COMPOSER INSTALL
# ==================================================

echo "[6/10] Installing Composer dependencies..."

$PHP "$COMPOSER" install \
    --no-dev \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction

# ==================================================
# 7. SYNC PUBLIC ASSETS
# ==================================================

echo "[7/10] Synchronizing public assets..."

rsync -av \
    --exclude='/index.php' \
    --exclude='/.htaccess' \
    --exclude='/storage' \
    --exclude='/hot' \
    "$APP_DIR/public/" \
    "$PUBLIC_DIR/"

# ==================================================
# 8. DATABASE MIGRATION
# ==================================================

echo "[8/10] Checking database migration..."

$PHP artisan optimize:clear

$PHP artisan migrate --force

# ==================================================
# 9. OPTIMIZE APPLICATION
# ==================================================

echo "[9/10] Optimizing Laravel..."

$PHP artisan optimize

# ==================================================
# 10. APPLICATION UP
# ==================================================

echo "[10/10] Disabling maintenance mode..."

$PHP artisan up

MAINTENANCE=0

# ==================================================
# DEPLOYMENT COMPLETED
# ==================================================

END_TIME=$(date +%s)
DURATION=$((END_TIME - START_TIME))

echo ""
echo "=========================================="
echo " DEPLOYMENT SUCCESSFUL"
echo "=========================================="
echo "Website  : https://app.ard-karoseri.com"
echo "Branch   : $BRANCH"
echo "Commit   : $($GIT rev-parse --short HEAD)"
echo "Finished : $(date '+%Y-%m-%d %H:%M:%S')"
echo "Duration : ${DURATION} seconds"
echo "=========================================="
echo ""