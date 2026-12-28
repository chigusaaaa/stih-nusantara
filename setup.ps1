Write-Host "=== Setup Portal STIH Nusantara (Project 9 UAS Web) ===" -ForegroundColor Cyan

if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host "[ERROR] PHP tidak ditemukan di PATH. Jalankan dari Laragon Terminal atau tambahkan PHP 8.3+ ke PATH." -ForegroundColor Red
    exit 1
}

php -v
composer install
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

npm install
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

npm run build
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

if (-not (Test-Path ".env")) {
    Copy-Item "env.example.txt" ".env"
    php artisan key:generate
    Write-Host "[INFO] File .env dibuat dari env.example.txt. Buat database MySQL 'stih_nusantara', lalu jalankan: php artisan migrate --seed" -ForegroundColor Yellow
}

php artisan storage:link 2>$null
Write-Host "=== Menjalankan Automated Feature Tests ===" -ForegroundColor Cyan
php artisan test
