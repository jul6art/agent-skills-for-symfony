#!/usr/bin/env bash
# Installs the application the evaluations run against. Once per clone; needs PHP 8.4 with pdo_sqlite, and Composer.
set -euo pipefail
cd "$(dirname "$0")/shop"
composer install --no-interaction --quiet
php ../grow.php
mkdir -p var
: > var/shop.db
bin/console doctrine:migrations:migrate --no-interaction --quiet
# The tables of the generated entities, in a migration of their own.
if [ "$(find src/Migrations -name 'Version*.php' | wc -l)" -eq 1 ]; then
    bin/console doctrine:migrations:diff --no-interaction --quiet
    bin/console doctrine:migrations:migrate --no-interaction --quiet
fi
bin/console doctrine:schema:validate
vendor/bin/phpunit
