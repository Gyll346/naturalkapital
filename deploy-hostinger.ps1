[CmdletBinding()]
param(
    [string]$RemoteHost = "hostinger",
    [string]$RemoteDir = "/home/u8426292/naturalkapital",
    [string]$PublicHtml = "/home/u8426292/public_html"
)

$ErrorActionPreference = "Stop"

Write-Host "`n[1/4] Memeriksa koneksi SSH ke Hostinger ($RemoteHost)..." -ForegroundColor Cyan
ssh $RemoteHost "echo 'Koneksi SSH Hostinger Sukses!'"

Write-Host "`n[2/4] Menarik kode terbaru dari branch main GitHub..." -ForegroundColor Cyan
ssh $RemoteHost "cd $RemoteDir && git fetch origin && git reset --hard origin/main"
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host "`n[3/4] Menjalankan Composer, Migrasi, dan Cache Optimization Laravel..." -ForegroundColor Cyan
$remoteCmd = "cd $RemoteDir && rm -f bootstrap/cache/*.php && /opt/alt/php82/usr/bin/php /usr/local/bin/composer install --no-dev -o --no-scripts --no-interaction && /opt/alt/php82/usr/bin/php artisan package:discover --ansi && /opt/alt/php82/usr/bin/php artisan migrate --force && /opt/alt/php82/usr/bin/php artisan optimize && ln -sfn $RemoteDir/assets $PublicHtml/assets && ln -sfn $RemoteDir/storage/app/public $PublicHtml/storage && chmod -R 775 $RemoteDir/storage $RemoteDir/bootstrap/cache"
ssh $RemoteHost $remoteCmd
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host "`n[4/4] Selesai! Website sudah live di: https://naturalkapital.or.id" -ForegroundColor Green
