param(
    [Parameter(Mandatory = $true)]
    [string]$BackupDir,
    [string]$ContainerName = "lp3h-db",
    [string]$DbName = "lp3h_db",
    [string]$DbUser = "root",
    [string]$DbPassword = ""
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $BackupDir)) {
    throw "Direktori backup tidak ditemukan: $BackupDir"
}

# 1. Restore Database
$sqlFile = Get-ChildItem -Path $BackupDir -Filter "*.sql" | Select-Object -First 1
$sqliteFile = Get-ChildItem -Path $BackupDir -Filter "*.sqlite" | Select-Object -First 1

if ($sqlFile) {
    $envArg = if ($DbPassword) { "-p$DbPassword" } else { "" }
    Get-Content $sqlFile.FullName -Raw | docker exec -i $ContainerName mysql -u $DbUser $envArg $DbName
    Write-Host "[OK] Restore MySQL dari $($sqlFile.Name) selesai."
} elseif ($sqliteFile) {
    Copy-Item $sqliteFile.FullName ".\database\database.sqlite" -Force
    Write-Host "[OK] Restore SQLite dari $($sqliteFile.Name) selesai."
} else {
    Write-Warning "Tidak ada file .sql atau .sqlite di $BackupDir."
}

# 2. Restore Berkas Privat
$privateZip = Get-ChildItem -Path $BackupDir -Filter "private_storage_*.zip" | Select-Object -First 1
if ($privateZip) {
    New-Item -ItemType Directory -Force -Path ".\storage\app\private" | Out-Null
    Expand-Archive -Path $privateZip.FullName -DestinationPath ".\storage\app\private" -Force
    Write-Host "[OK] Restore private storage dari $($privateZip.Name) selesai."
}

Write-Host "[SELESAI] Proses recovery LP3H selesai."
