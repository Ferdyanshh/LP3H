#!/usr/bin/env bash
set -euo pipefail

if [ $# -lt 1 ]; then
    echo "Penggunaan: $0 <path_file_backup.sql>"
    exit 1
fi

BACKUP_FILE="$1"

if [ ! -f "$BACKUP_FILE" ]; then
    echo "File backup tidak ditemukan: $BACKUP_FILE"
    exit 1
fi

echo "Merestore database lp3h_db dari ${BACKUP_FILE} ..."

docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -u root "$MYSQL_DATABASE"' < "$BACKUP_FILE"

echo "Restore database selesai."
