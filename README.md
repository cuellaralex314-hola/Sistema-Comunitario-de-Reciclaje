# Sistema Comunitario de Gestión y Reciclaje de Residuos

Aplicación web para que los vecinos de Formosa aprendan a separar sus residuos, publiquen materiales reciclables y pidan que los retiren a domicilio. Un administrador asigna cada retiro a un recolector, que lo completa cargando los kilos reales.

## Índice

1. [Tecnologías](#1-tecnologías)
2. [Requisitos](#2-requisitos)
3. [Levantar el proyecto en tu PC](#3-levantar-el-proyecto-en-tu-pc)
4. [Usuarios de prueba](#4-usuarios-de-prueba)
5. [Ejecutar las pruebas](#5-ejecutar-las-pruebas)
6. [Cómo trabajamos con Git](#6-cómo-trabajamos-con-git)
7. [Integración continua](#7-integración-continua)
8. [Despliegue en Railway](#8-despliegue-en-railway)
9. [Estructura del proyecto](#9-estructura-del-proyecto)
10. [Problemas frecuentes](#10-problemas-frecuentes)

---

## 1. Tecnologías

| Capa | Tecnología |
| --- | --- |
| Lenguaje | PHP 8.3 o superior (probado en 8.3 y 8.4) |
| Framework | Laravel 13 |
| Base de datos | MySQL 8 o MariaDB (XAMPP) |
| Vistas | Blade + Tailwind CSS, compilado con Vite |
| Pruebas | PHPUnit |
| Integración continua | GitHub Actions |
| Despliegue | Railway |

## 2. Requisitos

Instalá esto antes de empezar:

- **PHP 8.3 o superior** con las extensiones `pdo_mysql`, `mbstring`, `fileinfo` y `openssl` (XAMPP las trae).
- **Composer** (gestor de paquetes de PHP): <https://getcomposer.org>
- **Node.js 22** y npm: <https://nodejs.org>
- **MySQL o MariaDB**. En Windows, lo más simple es **XAMPP**.
- **Git**: <https://git-scm.com>

Para comprobar las versiones:

```bash
php -v
composer -V
node -v
git --version
```

## 3. Levantar el proyecto en tu PC

### 3.1 Clonar el repositorio

```bash
git clone https://github.com/cuellaralex314-hola/Sistema-Comunitario-de-Reciclaje.git
cd Sistema-Comunitario-de-Reciclaje
git checkout develop
```

> Trabajamos sobre la rama `develop`. `main` solo tiene versiones entregadas.

### 3.2 Instalar las dependencias

```bash
composer install
npm install
```

### 3.3 Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

En Windows (PowerShell), si `cp` no funciona: `copy .env.example .env`.

Abrí `.env` y revisá los datos de MySQL. Con XAMPP, los valores por defecto ya sirven:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reciclaje_comunitario
DB_USERNAME=root
DB_PASSWORD=
```

### 3.4 Crear las bases de datos

Prendé **Apache** y **MySQL** en el panel de XAMPP. Entrá a <http://localhost/phpmyadmin> y creá **dos** bases con cotejamiento `utf8mb4_unicode_ci`:

| Base | Para qué |
| --- | --- |
| `reciclaje_comunitario` | La que usa el sistema |
| `reciclaje_comunitario_test` | La que usan las pruebas automáticas (se borra y recrea en cada test) |

### 3.5 Crear las tablas y los datos iniciales

```bash
php artisan migrate --seed
php artisan storage:link
```

- `migrate` crea todas las tablas.
- `--seed` carga roles, permisos, barrios, categorías, artículos, puntos de recepción y los usuarios de prueba.
- `storage:link` permite que se vean las fotos subidas.

Para empezar de cero (borra todo y vuelve a cargar): `php artisan migrate:fresh --seed`.

### 3.6 Levantar el servidor

En una terminal:

```bash
npm run dev
```

En otra terminal:

```bash
php artisan serve
```

Abrí <http://localhost:8000>.

> Si no vas a modificar estilos, en lugar de `npm run dev` podés ejecutar una sola vez `npm run build`.

## 4. Usuarios de prueba

Todos tienen la contraseña `password`. **Solo para desarrollo:** en producción se cambian.

| Email | Rol | Después del login va a |
| --- | --- | --- |
| `admin@reciclaje.test` | Administrador | `/admin` |
| `laura@reciclaje.test` | Vecina | `/vecino` |
| `diego@reciclaje.test` | Vecino | `/vecino` |
| `coop@reciclaje.test` | Recolector | `/recolector/retiros` |

## 5. Ejecutar las pruebas

```bash
php artisan test
```

- Las pruebas usan la base `reciclaje_comunitario_test` (definida en `phpunit.xml`), así que **no tocan tus datos**.
- Todas tienen que pasar antes de subir cambios.
- Para ejecutar un solo archivo: `php artisan test --filter=NotificacionesTest`.

Si fallan muchas a la vez con errores como *"Table users doesn't exist"*, una migración está fallando. Para ver cuál (PowerShell):

```powershell
$env:DB_DATABASE="reciclaje_comunitario_test"
php artisan migrate:fresh --seed
Remove-Item Env:DB_DATABASE
```

## 6. Cómo trabajamos con Git

Usamos **GitFlow simplificado**:

```
main      ← versiones entregadas (v1.0)
  └── develop   ← integración: acá se une todo lo terminado
        ├── feature/T36-crear-solicitud
        ├── feature/REC-47-notificaciones
        └── fix/layout-conflicto
```

**Reglas:**

- Nadie sube cambios directo a `main` ni a `develop`: todo entra por **Pull Request**.
- Cada tarea tiene su propia rama, creada **desde `develop` actualizado**.
- Un PR se une solo si **el CI está en verde** y otro integrante lo **aprobó**.

### 6.1 Empezar una tarea

```bash
git checkout develop
git pull origin develop
git checkout -b feature/T36-crear-solicitud
```

Nombres de rama:

| Tipo | Ejemplo |
| --- | --- |
| Funcionalidad nueva | `feature/T36-crear-solicitud` |
| Corrección | `fix/layout-conflicto` |
| Integración continua | `ci/volver-php-83` |

### 6.2 Guardar los cambios (commit)

```bash
git status
git add .
git commit -m "feat(solicitudes): crear solicitud de retiro (T36)"
```

Usamos **commits convencionales**: `tipo(área): descripción`.

| Tipo | Cuándo |
| --- | --- |
| `feat` | Funcionalidad nueva |
| `fix` | Corrección de un error |
| `test` | Solo pruebas |
| `docs` | Documentación |
| `ci` | Cambios del pipeline |
| `chore` | Mantenimiento (dependencias, configuración) |

### 6.3 Subir la rama y abrir el Pull Request

```bash
php artisan test
git push -u origin feature/T36-crear-solicitud
```

En GitHub:

1. Aparece un cartel amarillo: tocá **Compare & pull request**.
2. Revisá que diga **base: `develop`** ← **compare: tu rama**.
3. Escribí qué hiciste y cómo probarlo, y elegí un **Reviewer**.
4. Tocá **Create pull request** y esperá que el CI quede en verde.

### 6.4 Revisar y unir un PR

1. Pestaña **Files changed** → **Review changes** → **Approve** → **Submit review**.
2. Pestaña **Conversation** → **Merge pull request** → **Confirm merge**.

### 6.5 Mantener tu rama al día

Si `develop` avanzó mientras trabajabas:

```bash
git checkout develop
git pull origin develop
git checkout feature/mi-rama
git merge develop
```

**Si hay conflictos:**

1. VS Code marca cada uno con botones: **Aceptar cambio actual** (lo tuyo), **Aceptar cambio entrante** (lo de `develop`) o **Aceptar ambos cambios**.
2. Elegí o combiná, y guardá.
3. **Antes de hacer commit**, comprobá que no quedó ninguna marca:

   ```bash
   git grep -n "<<<<<<<"
   ```

   Si no muestra nada, está limpio.
4. `git add .`, `git commit --no-edit` y `git push`.

> Los archivos que suelen chocar son `routes/web.php`, `resources/views/layouts/*.blade.php` y `composer.lock`. Avisá en el grupo antes de tocarlos.

## 7. Integración continua

El workflow **CI - Laravel** (`.github/workflows/ci.yml`) se ejecuta en cada push y Pull Request a `main` y `develop`:

1. Prepara PHP 8.3 y 8.4 (en paralelo).
2. Levanta un MySQL 8 con la base de pruebas.
3. Instala dependencias y compila el frontend.
4. Ejecuta `php artisan test`.

Los resultados se ven en la pestaña **Actions** y en cada PR.

## 8. Despliegue en Railway

1. **New Project → Empty Project.**
2. **+ Create → Database → Add MySQL** (dejar el nombre `MySQL`).
3. **+ Create → GitHub Repo** → elegir el repositorio.
4. En el servicio de la app, **Settings → Source → Branch:** `main` (o `develop` para pruebas).
5. **Variables → Raw Editor:** pegar el contenido de `.env.railway.example` y completar `APP_KEY` con el resultado de `php artisan key:generate --show`.
6. **Settings → Networking → Generate Domain** (antes de desplegar: lo necesita `APP_URL`).
7. **Settings → Deploy → Pre-deploy command**, en el primer despliegue:

   ```
   php artisan config:clear && php artisan migrate --force --seed
   ```

   Y después, siempre:

   ```
   php artisan config:clear && php artisan migrate --force
   ```

   (sin `--seed`, para que no se vuelva a poner la contraseña de prueba).
8. Tocar **Deploy** en la barra de cambios y revisar los **Deploy Logs**.
9. Entrar con el admin y **cambiar su contraseña**.

> `.env.railway.example` no tiene contraseñas. La `APP_KEY` real solo se carga en Railway, nunca en el repositorio.

## 9. Estructura del proyecto

| Carpeta | Contenido |
| --- | --- |
| `app/Http/Controllers` | Controladores por área (`Auth`, `Admin`, `Recolector`) |
| `app/Http/Requests` | Validación de cada formulario |
| `app/Http/Middleware` | `VerificarRol`, `CerrarSesionSiInactivo` |
| `app/Services` | Lógica de negocio (`CambioEstadoSolicitudService`, `FotoMaterialService`) |
| `app/Policies` | Quién puede hacer cada acción sobre un registro |
| `app/Models` | Modelos Eloquent y sus relaciones |
| `app/Enums`, `app/Events`, `app/Listeners`, `app/Notifications` | Estados, eventos y avisos |
| `database/migrations` | Estructura de la base de datos |
| `database/seeders` | Datos iniciales |
| `database/factories` | Datos de prueba para los tests |
| `resources/views` | Vistas Blade |
| `routes/web.php` | Rutas del sistema |
| `tests/Feature` | Pruebas automáticas |

## 10. Problemas frecuentes

| Problema | Causa | Solución |
| --- | --- | --- |
| `vendor/autoload.php` no existe | Faltan las dependencias | `composer install` |
| Composer pide PHP 8.4.1 | `composer.lock` desactualizado | `git pull origin develop` (el proyecto fija PHP 8.3 en `composer.json`) |
| *Connection refused* en `127.0.0.1:3306` | MySQL apagado | Prender MySQL en XAMPP |
| *Vite manifest not found* | Falta compilar el frontend | `npm run build` o dejar `npm run dev` abierto |
| Los tests fallan en cadena con *Table doesn't exist* | Una migración falla o falta la base de pruebas | Ver la sección 5 |
| Las páginas se ven duplicadas o con `<<<<<<<` | Quedaron marcas de un conflicto de Git | Buscar con `git grep -n "<<<<<<<"` y resolver |
| No se ven las fotos subidas | Falta el enlace de `storage` | `php artisan storage:link` |
| Cambié `.env` y no toma los cambios | Configuración en caché | `php artisan config:clear` |

