# One-time setup for the IT 110 portfolio on Windows.
# Run from this folder in PowerShell:
#   powershell -ExecutionPolicy Bypass -File .\setup.ps1

$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

function Refresh-Path {
    $env:Path = [Environment]::GetEnvironmentVariable('Path', 'Machine') + ';' +
                [Environment]::GetEnvironmentVariable('Path', 'User')
}

function Need($cmd) { -not (Get-Command $cmd -ErrorAction SilentlyContinue) }

Write-Host "`n== 1/6 Checking PHP + Composer ==" -ForegroundColor Cyan
if ((Need php) -or (Need composer)) {
    Write-Host 'Installing PHP 8.4 + Composer (official Laravel installer, php.new)...'
    [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
    Invoke-Expression ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
    Refresh-Path
}
php -v | Select-Object -First 1

Write-Host "`n== 2/6 Checking Node.js ==" -ForegroundColor Cyan
$nodeOk = $false
if (-not (Need node)) {
    $v = [version]((node -v).TrimStart('v'))
    $nodeOk = ($v -ge [version]'22.18.0')
}
if (-not $nodeOk) {
    Write-Host 'Installing/upgrading Node.js LTS (22.18+ needed) with winget...'
    winget upgrade -e --id OpenJS.NodeJS.LTS --accept-source-agreements --accept-package-agreements
    if ($LASTEXITCODE -ne 0) {
        winget install -e --id OpenJS.NodeJS.LTS --accept-source-agreements --accept-package-agreements
    }
    Refresh-Path
}
node -v

Write-Host "`n== 3/6 Installing PHP packages ==" -ForegroundColor Cyan
composer install --no-interaction

Write-Host "`n== 4/6 Environment + SQLite database ==" -ForegroundColor Cyan
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate --force
if (-not (Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File | Out-Null }
php artisan migrate:fresh --seed --force

Write-Host "`n== 5/6 Installing JS packages ==" -ForegroundColor Cyan
npm install --no-audit --no-fund

Write-Host "`n== 6/6 Building the frontend ==" -ForegroundColor Cyan
npm run build
if ($LASTEXITCODE -ne 0) { Write-Host 'Frontend build failed - copy the error above to Claude.' -ForegroundColor Red; exit 1 }

Write-Host "`nDone! Start the app with:  composer run dev" -ForegroundColor Green
Write-Host 'Then open http://localhost:8000'
Write-Host 'Owner login:   owner@portfolio.test / password'
Write-Host 'Visitor login: visitor@portfolio.test / password (non-owner test account)'
