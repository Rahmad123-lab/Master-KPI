
# =====================================================
# KPI JIKONG - LARAVEL ENVIRONMENT SETUP
# Laravel 12 + Docker + MySQL 8
# =====================================================

$ErrorActionPreference = "Stop"

Write-Host "`n======================================" -ForegroundColor Cyan
Write-Host " KPI JIKONG - ENVIRONMENT SETUP" -ForegroundColor Cyan
Write-Host "======================================`n" -ForegroundColor Cyan

# 1. Pastikan berada di root project
if (!(Test-Path "docker-compose.yml")) {
    Write-Host "ERROR: docker-compose.yml tidak ditemukan!" -ForegroundColor Red
    exit 1
}

# 2. Periksa file .env
$envPath = Join-Path (Get-Location) "src/.env"

if (!(Test-Path $envPath)) {
    Write-Host "ERROR: src/.env tidak ditemukan!" -ForegroundColor Red
    exit 1
}

# 3. Update konfigurasi ENV
Write-Host "[1/7] Mengatur konfigurasi ENV..." -ForegroundColor Yellow

$content = [System.IO.File]::ReadAllText($envPath)

$settings = @{
    "APP_NAME" = '"KPI Jikong"'
    "APP_ENV" = "local"
    "APP_DEBUG" = "true"
    "APP_URL" = "http://localhost:8082"
    "DB_CONNECTION" = "mysql"
    "DB_HOST" = "db"
    "DB_PORT" = "3306"
    "DB_DATABASE" = "kpi_kendali"
    "DB_USERNAME" = "root"
    "DB_PASSWORD" = "root"
    "SESSION_DRIVER" = "file"
    "SESSION_LIFETIME" = "120"
    "QUEUE_CONNECTION" = "sync"
    "CACHE_STORE" = "file"
}

foreach ($key in $settings.Keys) {
    $pattern = "(?m)^#?\s*$([regex]::Escape($key))=.*$"
    $replacement = "$key=$($settings[$key])"

    if ([regex]::IsMatch($content, $pattern)) {
        $content = [regex]::Replace(
            $content,
            $pattern,
            [System.Text.RegularExpressions.MatchEvaluator]{
                param($match)
                return $replacement
            },
            1
        )
    }
    else {
        $content += "`r`n$replacement"
    }
}

# Pastikan APP_KEY tersedia, tanpa menimpa key lama
if ($content -notmatch '(?m)^APP_KEY=') {
    $content = $content.Replace(
        "APP_ENV=local",
        "APP_ENV=local`r`nAPP_KEY="
    )
}

[System.IO.File]::WriteAllText(
    $envPath,
    $content,
    [System.Text.UTF8Encoding]::new($false)
)

Write-Host "ENV berhasil diperbarui." -ForegroundColor Green

# 4. Perbaiki permission storage
Write-Host "`n[2/7] Memperbaiki permission Laravel..." -ForegroundColor Yellow

docker compose exec -u root app sh -lc "chmod 1777 /tmp && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache && chown -R www-data:www-data storage bootstrap/cache && chmod -R 775 storage bootstrap/cache"

if ($LASTEXITCODE -ne 0) {
    throw "Gagal memperbaiki permission."
}

Write-Host "Permission berhasil diperbaiki." -ForegroundColor Green

# 5. Generate APP_KEY jika masih kosong
Write-Host "`n[3/7] Memeriksa APP_KEY..." -ForegroundColor Yellow

docker compose exec app php artisan config:clear

if ($LASTEXITCODE -ne 0) {
    throw "Gagal membersihkan konfigurasi."
}

$envContent = Get-Content $envPath -Raw

if ($envContent -match '(?m)^APP_KEY=\s*$') {
    docker compose exec app php artisan key:generate

    if ($LASTEXITCODE -ne 0) {
        throw "Gagal membuat APP_KEY."
    }
}

Write-Host "APP_KEY berhasil diperiksa." -ForegroundColor Green


# 6. Tunggu MySQL siap
Write-Host "`n[4/7] Menunggu MySQL siap..." -ForegroundColor Yellow

$ready = $false

for ($i = 1; $i -le 30; $i++) {

    $output = docker compose exec -T db sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqladmin ping -h localhost -uroot --silent' 2>&1

    if ($LASTEXITCODE -eq 0) {
        $ready = $true
        Write-Host "MySQL siap digunakan." -ForegroundColor Green
        break
    }

    Start-Sleep -Seconds 2
}

if (!$ready) {
    throw "MySQL belum siap. Periksa docker compose logs db."
}


# 7. Bersihkan cache dan jalankan migration
Write-Host "`n[5/7] Membersihkan cache Laravel..." -ForegroundColor Yellow

docker compose exec app php artisan optimize:clear

if ($LASTEXITCODE -ne 0) {
    throw "Gagal membersihkan cache Laravel."
}

Write-Host "`n[6/7] Menjalankan migration..." -ForegroundColor Yellow

docker compose exec app php artisan migrate --force

if ($LASTEXITCODE -ne 0) {
    throw "Migration database gagal."
}

# 8. Restart aplikasi
Write-Host "`n[7/7] Restart container aplikasi..." -ForegroundColor Yellow

docker compose restart app nginx

if ($LASTEXITCODE -ne 0) {
    throw "Gagal restart container."
}

Write-Host "`n======================================" -ForegroundColor Green
Write-Host " SETUP KPI JIKONG BERHASIL!" -ForegroundColor Green
Write-Host "======================================" -ForegroundColor Green

Write-Host "`nAlamat aplikasi:"
Write-Host "http://localhost:8082" -ForegroundColor Cyan

Write-Host "`nStatus Docker:"
docker compose ps
