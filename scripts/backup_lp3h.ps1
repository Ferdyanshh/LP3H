param(
    [string]$BackupRoot = ".\storage\backups",
    [string]$ContainerName = "lp3h-db",
    [string]$DbName = "lp3h_db",
    [string]$DbUser = "root",
    [string]$DbPassword = "",
    [int]$RetentionDays = 14
)

$ErrorActionPreference = "Stop"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$targetDir = Join-Path $BackupRoot $timestamp
New-Item -ItemType Directory -Force -Path $targetDir | Out-Null

# 1. Backup Database (Docker MySQL atau SQLite lokal)
$dockerRunning = $false
if (Get-Command docker -ErrorAction SilentlyContinue) {
    $running = docker ps --filter "name=$ContainerName" --format "{{.Names}}" 2>$null
    if ($running -eq $ContainerName) { $dockerRunning = $true }
}

if ($dockerRunning) {
    $sqlFile = Join-Path $targetDir "${DbName}_${timestamp}.sql"
    $envArg = if ($DbPassword) { "-p$DbPassword" } else { "" }
    docker exec $ContainerName mysqldump -u $DbUser $envArg --single-transaction --routines --triggers $DbName > $sqlFile
    Write-Host "[OK] Backup MySQL container '$ContainerName' tersimpan di $sqlFile"
} elseif (Test-Path ".\database\database.sqlite") {
    $sqliteBackup = Join-Path $targetDir "database_${timestamp}.sqlite"
    Copy-Item ".\database\database.sqlite" $sqliteBackup
    Write-Host "[OK] Backup SQLite lokal tersimpan di $sqliteBackup"
} else {
    Write-Warning "Container '$ContainerName' tidak berjalan dan database.sqlite tidak ditemukan. Gunakan mysqldump manual jika memakai MySQL lokal."
}

# 2. Backup Berkas Privat (KTP & Lampiran Tugas)
if (Test-Path ".\storage\app\private") {
    $privateZip = Join-Path $targetDir "private_storage_${timestamp}.zip"
    Compress-Archive -Path ".\storage\app\private\*" -DestinationPath $privateZip -Force
    Write-Host "[OK] Backup private storage tersimpan di $privateZip"
}

# 3. Retensi Otomatis
Get-ChildItem -Path $BackupRoot -Directory |
    Where-Object { $_.CreationTime -lt (Get-Date).AddDays(-$RetentionDays) } |
    Remove-Item -Recurse -Force

Write-Host "[SELESAI] Proses backup LP3H selesai ($timestamp)."
