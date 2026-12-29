# CLAUDE.md

Este archivo da contexto a Claude Code (claude.ai/code) para trabajar en este repositorio.

## Descripción del proyecto

App Laravel mobile-first para gestionar *consignaciones* (depósitos) a *personas* registradas. Stack: Laravel 13 · Livewire 4 · Blade · Tailwind CSS 3 · Alpine.js · Spatie Permission · Laravel Auditing. Los textos de la interfaz y los mensajes de validación están en español.

## Comandos

```bash
# Instalación inicial (dependencias, .env, key, migraciones, build)
composer setup

# Servidor de desarrollo (corre php artisan serve + queue:listen + logs de pail + vite juntos)
composer dev

# Correr todos los tests (usa SQLite :memory: — no necesita MySQL)
composer test
# equivale a: php artisan config:clear && php artisan test
php artisan test --filter=ExampleTest      # un solo archivo/método de test

# Lint de PHP (Laravel Pint)
./vendor/bin/pint

# Frontend
npm run dev        # Servidor Vite con HMR
npm run build      # Build de producción

# Base de datos
php artisan migrate:fresh --seed   # corre RoleSeeder, AdminSeeder, TestDataSeeder
```

## Arquitectura

- Estructura estándar de Laravel — no hay capa de repositorios/servicios más allá de `app/Services/OcrService.php`. Los controladores hablan directamente con los modelos Eloquent.
- El frontend es Blade + Livewire, no un SPA en JS. Solo hay un componente Livewire real de un solo archivo: `resources/views/components/buscar-persona.blade.php` (clase anónima con `new class extends Component`, bloque PHP arriba del markup Blade). Todo lo demás dentro de `resources/views/components/` es un componente Blade normal.
- Dos recursos principales manejan la app: **Personas** (`PersonaController`, `resources/views/personas/`) y **Consignaciones** (`ConsignacionController`, `resources/views/consignaciones/`), más **Reportes** (`ReporteController`, solo admin) para KPIs, exportación PDF/Excel, y un visor de auditoría.

### Rutas (`routes/web.php`)
- `Route::resource('consignaciones', ...)->parameters(['consignaciones' => 'consignacion'])` — el parámetro del route model binding es `$consignacion`, en singular, no `$consignaciones`.
- `POST consignaciones/{consignacion}/interes` (aplicar 5% de interés) está restringido a `role:administradora`.
- `reportes/*` (index, exportar PDF, exportar Excel) está completamente protegido por `role:administradora`.
- `comprobantes/{consignacion}` redirige a una URL firmada temporal del archivo del comprobante (no sirve el archivo directamente).
- `POST ocr/procesar` corre OCR sobre una imagen de comprobante subida para precargar el formulario de consignación.
- Las rutas de autenticación (Breeze) están en `routes/auth.php`.

### Modelo de datos
- Todos los modelos usan llaves primarias **ULID** (`HasUlids`), no autoincremento. Las llaves foráneas usan `foreignUlid()` en las migraciones.
- `Persona` y `Consignacion` usan `SoftDeletes` e implementan `Auditable` de Owen-IT (escriben en la tabla `audits`, visible en el log de auditoría de Reportes).
- `Grupo` (carpetas de personas): `Persona belongsTo Grupo` opcional, una persona está en un solo grupo. Al eliminar un grupo sus personas quedan sin grupo (`nullOnDelete`); eliminar es solo para `administradora`. El catálogo, el listado y mover personas viven en `buscar-persona.blade.php`; los colores en `Grupo::COLORES` y `.g-*` de `app.css`.
- `Consignacion belongsTo Persona`; los campos de interés (`interes_aplicado`, `total_con_interes`, `interes_aplicado_by`, `interes_aplicado_at`) solo se setean desde `aplicarInteres()`, que tiene hardcodeada una tasa del 5% — el interés no se puede editar desde el formulario normal de actualización.
- Roles (Spatie Permission): `administradora` (acceso total — eliminar, reportes, aplicar interés) y `secretaria` (todo lo demás). Sembrados por `RoleSeeder`; el usuario admin por defecto lo crea `AdminSeeder` como `admin@xiands.com` / `password`.
- `PersonaPolicy` / `ConsignacionPolicy`: `viewAny`/`view`/`create`/`update` retornan `true` para cualquier usuario autenticado; `delete`/`restore`/`forceDelete` requieren el rol `administradora`. Los controladores actualmente solo llaman `$this->authorize('delete', ...)` explícitamente en `destroy()` — las demás acciones dependen del middleware `role:` a nivel de ruta, no de las policies.

### Despliegue (Docker)

- `Dockerfile` multi-etapa (PHP 8.4-CLI + supervisord). Corre 3 procesos: `artisan serve` (puerto 8000, servidor embebido de PHP — sin nginx), el worker de cola (`queue:work`) y el scheduler (`schedule:work`).
- `docker/` contiene `supervisord.conf`, `php.ini` (opcache) y `entrypoint.sh`.

### Almacenamiento de archivos (comprobantes)
- Los comprobantes subidos van al disco definido en `config('filesystems.comprobantes_disk')` (env `FILESYSTEM_COMPROBANTES`, disco `b2` = Backblaze B2 vía driver compatible con S3).
- `ConsignacionController::disk()` cae a `local` si el disco es `b2` pero no tiene una key configurada — no asumas que B2 siempre está disponible; revisa este fallback si estás depurando problemas de almacenamiento.
- Las URLs para ver un comprobante siempre son firmadas y temporales (`Storage::disk(...)->temporaryUrl(...)`), generadas al momento de leer, nunca persistidas.

### Copias de la base de datos
- `respaldo:base-datos` (`app/Console/Commands/RespaldarBaseDatos.php`, programado en `routes/console.php`, solo en producción) sube una copia al día a Backblaze: `respaldos/xiands-AAAA-MM-DD.sql.gz`, y borra las de más de 30 días. `--forzar` rehace la de hoy. Si falla queda en los logs de `app`.
- Restaurar (reemplaza los datos actuales): descargar el archivo y, en `/opt/xiands`, `gunzip -c copia.sql.gz | docker compose -f docker-compose.prod.yml exec -T db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysql -u xiands xiands'`.

### OCR (`app/Services/OcrService.php`)
- Despacha según `config('services.ocr.engine')`: `tesseract` (vía `thiagoalessio/tesseract-ocr`, requiere el binario de Tesseract instalado en el host) o `google_vision` (stub, no implementado — siempre retorna `null`). El valor por defecto es `none`, es decir, el OCR no hace nada a menos que se configure explícitamente.
- El parseo por regex (`parsearTexto`) extrae fecha, valor monetario, una lista hardcodeada de bancos colombianos, y un número de referencia del texto crudo del OCR — es heurístico, no un parser estructurado.

### Reportes/exportaciones (`ReporteController`, `app/Exports/`)
- La exportación a PDF usa `barryvdh/laravel-dompdf`; la exportación a Excel usa `maatwebsite/excel`. Ambas aceptan `tipo` (`consignaciones`|`personas`) y filtros opcionales `fecha_desde`/`fecha_hasta`, aplicados solo a la exportación de `consignaciones`.

### Estilos
- Tema claro y oscuro con variables CSS en `:root` y `[data-theme="dark"]` (`--bg`, `--surface`, `--line`, `--text*`, `--primary`, `--ok`, `--danger`, `--brand*`). Los estilos viven en `resources/css/app.css` dentro de `@layer components` (`.btn` + `.btn-primary|secondary|danger`, `.card`, `.input`, `.label`, `.rows`/`.row`, `.sheet`, etc.). Sin elección guardada se usa el tema del sistema (`localStorage: xiands-theme`). La zona de marca (`--brand`) es oscura en ambos temas para que el logo plateado resalte.
- Usa los componentes Blade antes que escribir markup: `x-field`, `x-password-input` (con ojito), `x-money-input`, `x-comprobante-input`, `x-bottom-sheet`, `x-confirm`, `x-page-header`, `x-consignacion-row`, `x-icon`. Montos con `@pesos($valor)`.
- Alpine lo carga Livewire (`@livewireScripts`): no lo importes en `resources/js/app.js` o se inicia dos veces.
- Todo input de formulario necesita un `<label>` visible — el placeholder nunca sustituye al label (regla mobile-first).
- Los botones interactivos deben medir al menos `48px` de alto (touch target) — la clase base `.btn` fuerza `min-height: 48px`.
- Navegación: barra inferior (`x-bottom-nav`) en móvil y barra lateral (`x-sidebar`) desde 1024px.

## Testing
- `phpunit.xml` fuerza SQLite `:memory:`, cache/sesión en array, cola sync — los tests nunca tocan la configuración de MySQL del `.env`. `RefreshDatabase` corre las migraciones automáticamente en cada test.
- `composer test` limpia la config cacheada primero (`config:clear`) para evitar que una cache vieja apuntando a MySQL rompa los tests con SQLite — corre los tests con `composer test` en vez de `php artisan test` directo si hay posibilidad de config cacheada.
- Además de los tests de auth/perfil, `tests/Feature/PantallasTest.php` abre todas las pantallas con cada rol y comprueba que `lang/es/validation.php` tenga todas las reglas de Laravel (así ningún aviso sale en inglés).

## Notas de entorno
- `.env` tiene `DB_CONNECTION` por defecto en MySQL (`xiands` / `root` / sin password) para desarrollo local — no lo usa el test suite.
- Sesión, cache y cola usan el driver `database` en operación normal (fuera de tests); el worker de la cola lo arranca `composer dev` (`queue:listen`) — si corres `artisan serve` manualmente en vez de `composer dev`, arranca `queue:listen` aparte para cualquier cosa que despache jobs.
- El locale por defecto de la app es español (`es`), el locale de Faker es `es_CO`.
