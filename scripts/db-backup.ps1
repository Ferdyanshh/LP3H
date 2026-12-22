param(
    [string]$OutputDir = "backups"
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $OutputDir)) {
    New-Item -ItemType Directory -Path $OutputDir | Out-Null
}

$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$backupFile = Join-Path $OutputDir "lp3h_db_$timestamp.sql"

Write-Host "Memulai backup database lp3h_db ke $backupFile ..."

docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqldump -u root --single-transaction --routines --triggers "$MYSQL_DATABASE"' | Out-File -FilePath $backupFile -Encoding utf8

if ($LASTEXITCODE -ne 0) {
    throw "Backup database gagal dengan exit code $LASTEXITCODE."
}

Write-Host "Backup selesai: $backupFile"
