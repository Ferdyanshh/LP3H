#!/usr/bin/env bash
set -euo pipefail

OUTPUT_DIR="${1:-backups}"
mkdir -p "$OUTPUT_DIR"

TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
BACKUP_FILE="${OUTPUT_DIR}/lp3h_db_${TIMESTAMP}.sql"

echo "Memulai backup database lp3h_db ke ${BACKUP_FILE} ..."

docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqldump -u root --single-transaction --routines --triggers "$MYSQL_DATABASE"' > "$BACKUP_FILE"

echo "Backup selesai: ${BACKUP_FILE}"
