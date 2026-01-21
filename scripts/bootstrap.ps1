param(
  [switch]$UseDocker
)

$ErrorActionPreference = "Stop"

function Assert-Command($name) {
  $cmd = Get-Command $name -ErrorAction SilentlyContinue
  if (-not $cmd) {
    throw "No se encontró '$name' en PATH. Instálalo o agrega PATH y vuelve a ejecutar."
  }
}

function Copy-TemplateIntoLaravelProject($projectPath) {
  $templatePath = Join-Path (Get-Location) "template"
  if (-not (Test-Path $templatePath)) { throw "No existe la carpeta template: $templatePath" }

  Write-Host "Copiando template hexagonal a $projectPath ..."
  Copy-Item -Path (Join-Path $templatePath "*") -Destination $projectPath -Recurse -Force
}

function Bootstrap-WithPhpComposer {
  Assert-Command "php"
  Assert-Command "composer"

  $root = Get-Location
  $projectPath = Join-Path $root "inventory-api"

  if (-not (Test-Path $projectPath)) {
    Write-Host "Creando Laravel (inventory-api) ..."
    composer create-project laravel/laravel inventory-api "^11.0" --no-interaction
  } else {
    Write-Host "inventory-api ya existe. No se recreará."
  }

  Copy-TemplateIntoLaravelProject $projectPath

  Set-Location $projectPath

  # Registramos el provider hexagonal en Laravel 11 (bootstrap/providers.php)
  $providersFile = Join-Path (Get-Location) "bootstrap\\providers.php"
  if (Test-Path $providersFile) {
    $providersContent = Get-Content $providersFile -Raw
    if ($providersContent -notmatch "HexagonalServiceProvider") {
      Write-Host "Registrando App\\Providers\\HexagonalServiceProvider en bootstrap/providers.php ..."
      $providersContent = $providersContent -replace "App\\\\Providers\\\\AppServiceProvider::class,(\s*)\]", "App\\Providers\\AppServiceProvider::class,`$1    App\\Providers\\HexagonalServiceProvider::class,`$1]"
      Set-Content -Path $providersFile -Value $providersContent -Encoding UTF8
    }
  }

  Write-Host "Instalando dependencias (Sanctum, Excel, Scribe) ..."
  composer require laravel/sanctum:^4.0 maatwebsite/excel:^3.1 knuckleswtf/scribe:^4.0 --no-interaction

  if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env" -Force
  }

  # Config por defecto para que funcione "out of the box" sin MySQL:
  # - SQLite local
  # - Queue en DB (para que import/export sean async de verdad)
  $dbFile = Join-Path (Get-Location) "database\\database.sqlite"
  if (-not (Test-Path $dbFile)) {
    New-Item -ItemType File -Path $dbFile -Force | Out-Null
  }

  $envPath = Join-Path (Get-Location) ".env"
  $env = Get-Content $envPath -Raw
  $env = $env -replace "^DB_CONNECTION=.*", "DB_CONNECTION=sqlite"
  $env = $env -replace "^DB_DATABASE=.*", "DB_DATABASE=$dbFile"
  if ($env -notmatch "^QUEUE_CONNECTION=") {
    $env += "`nQUEUE_CONNECTION=database`n"
  } else {
    $env = $env -replace "^QUEUE_CONNECTION=.*", "QUEUE_CONNECTION=database"
  }
  Set-Content -Path $envPath -Value $env -Encoding UTF8

  Write-Host "Generando APP_KEY ..."
  php artisan key:generate --force

  Write-Host "Publicando Sanctum ..."
  php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider" --force

  Write-Host "Publicando Scribe ..."
  php artisan vendor:publish --provider="Knuckles\\Scribe\\ScribeServiceProvider" --force

  Write-Host "Preparando tablas para colas (jobs/failed_jobs) ..."
  php artisan queue:table --force | Out-Null
  php artisan queue:failed-table --force | Out-Null

  Write-Host "Migrando base de datos ..."
  php artisan migrate --force

  Write-Host "Ejecutando seeders (crear usuario de prueba) ..."
  php artisan db:seed --force

  Write-Host "Generando OpenAPI con Scribe ..."
  php artisan scribe:generate

  Write-Host ""
  Write-Host "Listo. Próximos pasos:"
  Write-Host "  cd inventory-api"
  Write-Host "  php artisan serve"
  Write-Host "  php artisan queue:work"
  Write-Host ""
  Write-Host "Credenciales de prueba:"
  Write-Host "  Email: test@example.com"
  Write-Host "  Password: password"
}

function Bootstrap-WithDocker {
  Assert-Command "docker"

  $root = Get-Location
  $projectPath = Join-Path $root "inventory-api"

  # Creamos el proyecto Laravel dentro del contenedor de composer (sin requerir PHP/Composer local)
  if (-not (Test-Path $projectPath)) {
    Write-Host "Creando Laravel (inventory-api) dentro de contenedor ..."
    docker run --rm -v "${root}:/app" -w /app composer:2 `
      create-project laravel/laravel inventory-api "^11.0" --no-interaction
  } else {
    Write-Host "inventory-api ya existe. No se recreará."
  }

  Copy-TemplateIntoLaravelProject $projectPath

  Write-Host "Nota: para completar instalación (composer require / artisan) usa el runtime docker-compose del proyecto (pendiente) o instala PHP+Composer."
}

if ($UseDocker) {
  Bootstrap-WithDocker
} else {
  Bootstrap-WithPhpComposer
}


