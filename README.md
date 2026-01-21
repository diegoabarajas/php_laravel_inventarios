# Inventario Productos API (Laravel + Arquitectura Hexagonal)

Este repositorio contiene una **plantilla completa** (código + arquitectura + docs) para una API REST de inventario de productos:

- Autenticación basada en **tokens** (Laravel Sanctum)
- CRUD completo de productos
- Importación **CSV/Excel** con validación y auditoría de errores
- Exportación **CSV/Excel** pensada para +100k registros (jobs/colas + chunking)
- API versionada (`/api/v1`)
- Arquitectura **hexagonal** (Domain / Application / Infrastructure / Interfaces)
- Entrega con **README**, **archivo de ejemplo** de importación y **OpenAPI**

> Nota: en este equipo actualmente no está disponible `php`, `composer` ni `docker` en PATH.  
> Por eso la solución viene con un “bootstrap” que genera el proyecto Laravel y copia esta plantilla.

## Requisitos

Elige **una** de estas opciones:

- **Opción A (recomendada)**: instalar **PHP 8.2+** y **Composer**.
- **Opción B**: instalar **Docker Desktop** (si prefieres correr todo en contenedores).

## Instalación (Opción A: PHP + Composer)

1) Instala PHP 8.2+ y Composer, y asegúrate de que estos comandos funcionen:

```bash
php -v
composer -V
```

En Windows puedes automatizarlo con:

```powershell
.\scripts\setup-windows.ps1 -InstallPhp -InstallComposer
```

> Importante: abre una **nueva** terminal después para que se refresque el PATH.

2) En PowerShell, desde la raíz del repo, ejecuta:

```powershell
.\scripts\bootstrap.ps1
```

3) Levanta el servidor y el worker de colas (en 2 terminales):

```powershell
cd .\inventory-api
php artisan serve
php artisan queue:work
```

**Nota:** El bootstrap crea automáticamente un usuario de prueba con estas credenciales:
- **Email:** `test@example.com`
- **Password:** `password`

Puedes usarlas para autenticarte en la API y probar todos los endpoints.

## Instalación (Opción B: Docker)

Si instalas Docker Desktop, podrás usar:

```powershell
.\scripts\bootstrap.ps1 -UseDocker
```

> Si tu Docker no está en PATH, primero reinicia la terminal o agrega Docker a PATH.

## Arquitectura (Hexagonal)

Dentro del proyecto generado (`inventory-api/`):

- `app/Domain`: Entidades, Value Objects, Reglas del dominio y **puertos** (interfaces).
- `app/Application`: Casos de uso (servicios de aplicación) orquestando el dominio.
- `app/Infrastructure`: Adaptadores a DB/colas/archivos (Eloquent, Laravel Excel, etc.).
- `app/Interfaces`: Adaptadores de entrada (HTTP Controllers, Requests, Resources).

La idea: **el dominio no depende de Laravel**. Laravel vive en Interfaces/Infrastructure.

## Documentación API

- OpenAPI:
  - Placeholder en template: `inventory-api/docs/openapi.json`
  - Real (generado): `php artisan scribe:generate` (el bootstrap ya lo ejecuta)

## Ejemplo de importación

- Archivo: `inventory-api/examples/products_import_example.csv`

## Pasos del proyecto (checklist)

Total: **8 pasos**.

1. Crear proyecto Laravel y configuración base (**pending**: depende de tener PHP+Composer o Docker)
2. Estructura hexagonal (**completed** en la template)
3. Auth por token (**completed** en la template)
4. CRUD productos (**completed** en la template)
5. Import masivo + auditoría (**completed** en la template)
6. Export masivo (**completed** en la template)
7. Docs (OpenAPI/colección) (**in progress**: Scribe genera OpenAPI al bootstrap)
8. Bootstrap/template (**completed**)


