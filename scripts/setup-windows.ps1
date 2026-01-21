param(
  [switch]$InstallPhp,
  [switch]$InstallComposer
)

$ErrorActionPreference = "Stop"

function Assert-Command($name) {
  $cmd = Get-Command $name -ErrorAction SilentlyContinue
  if (-not $cmd) {
    throw "No se encontró '$name' en PATH."
  }
}

Assert-Command "winget"

if (-not $InstallPhp -and -not $InstallComposer) {
  Write-Host "Uso:"
  Write-Host "  .\\scripts\\setup-windows.ps1 -InstallPhp -InstallComposer"
  Write-Host ""
  Write-Host "Luego abre una NUEVA terminal y valida:"
  Write-Host "  php -v"
  Write-Host "  composer -V"
  exit 0
}

if ($InstallPhp) {
  Write-Host "Instalando PHP (winget: PHP.PHP) ..."
  winget install --id PHP.PHP --source winget --accept-package-agreements --accept-source-agreements
}

if ($InstallComposer) {
  Write-Host "Instalando Composer (winget: Composer.Composer) ..."
  winget install --id Composer.Composer --source winget --accept-package-agreements --accept-source-agreements
}

Write-Host ""
Write-Host "Listo. Abre una NUEVA terminal para que el PATH se refresque."


