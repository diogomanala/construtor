#!/bin/sh
# CLI only, private runtime report. No credential or customer data in output.
umask 077
cd "$(dirname "$0")" || exit 1
PHP=/opt/alt/php82/usr/bin/php
COMPOSER=/usr/local/bin/composer2
if [ ! -x "$PHP" ]; then PHP=/usr/bin/php; fi
report=../data/capi-runtime.txt
tmp="$report.$$"
trap 'rm -f "$tmp"' EXIT
{
    printf 'run_utc=%s\n' "$(date -u +%FT%TZ)"
    printf 'php=%s\n' "$PHP"
    if [ ! -f vendor/autoload.php ]; then
        if [ -f "$COMPOSER" ]; then
            "$PHP" "$COMPOSER" install --no-dev --no-interaction --prefer-dist --no-scripts --no-plugins --no-progress >/dev/null 2>&1
            printf 'composer_exit=%s\n' "$?"
        else
            printf 'composer_missing=1\n'
        fi
    else
        printf 'composer_already_installed=1\n'
    fi
    "$PHP" ../capi-worker.php
    printf 'worker_exit=%s\n' "$?"
    "$PHP" ../recovery-worker.php
    printf 'recovery_exit=%s\n' "$?"
} > "$tmp" 2>&1
mv -f "$tmp" "$report"
cat "$report"
