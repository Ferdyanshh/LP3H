param(
    [Parameter(Mandatory = $true)]
    [string]$BackupFile
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $BackupFile)) {
    throw "File backup tidak ditemukan: $BackupFile"
}

Write-Host "Merestore database lp3h_db dari $BackupFile ..."

Get-Content -Raw -Path $BackupFile | docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -u root "$MYSQL_DATABASE"'

if ($LASTEXITCODE -ne 0) {
    throw "Restore database gagal dengan exit code $LASTEXITCODE."
}

Write-Host "Restore database selesai."
