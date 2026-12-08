[CmdletBinding()]
param(
    [string]$RemoteHost = "hostinger",
    [string]$RemoteDir = "/home/u8426292/naturalkapital",
    [string]$PublicHtml = "/home/u8426292/public_html"
)

$ErrorActionPreference = "Stop"

Write-Host "`n[1/2] Menarik kode & menjalankan deploy di Hostinger ($RemoteHost)..." -ForegroundColor Cyan
$remoteCmd = "set -e; cd $RemoteDir && git fetch origin && git reset --hard origin/main && rm -f bootstrap/cache/*.php storage/framework/views/*.php && /opt/alt/php82/usr/bin/php /usr/local/bin/composer install --no-dev -o --no-scripts --no-interaction && /opt/alt/php82/usr/bin/php artisan package:discover --ansi && /opt/alt/php82/usr/bin/php artisan migrate --force && /opt/alt/php82/usr/bin/php artisan optimize && ln -sfn $RemoteDir/assets $PublicHtml/assets && ln -sfn $RemoteDir/storage/app/public $PublicHtml/storage && chmod -R 775 $RemoteDir/storage $RemoteDir/bootstrap/cache"
ssh -o ConnectTimeout=20 $RemoteHost $remoteCmd
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host "`n[2/2] Selesai! Website sudah live di: https://naturalkapital.or.id" -ForegroundColor Green
