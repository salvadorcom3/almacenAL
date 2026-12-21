# almacenAL — Almacén institucional de bienes de uso y consumo, Asamblea Legislativa de El Salvador

Contexto único para agentes y desarrolladores (`CLAUDE.md` solo lo importa). El avance diario está en `ESTADO.md`.

## Regla de sesión
**Antes de cerrar la sesión del día, actualizar `ESTADO.md`** con lo terminado y lo pendiente. Al iniciar, léelo primero.

## 1. Qué es
Sistema de almacén con inventario perpetuo valuado a **costo promedio ponderado**, desarrollado por salvadorcom3 sobre
`web-institucional-UI-KIT` 2.2.0 de Mauricio Cardoza (licencia MIT; copia del kit sin los micro-sistemas que no aplican).

Flujo principal: **requisición** de la unidad → **aprobación** de la jefatura de esa unidad (puede reducir
cantidades o rechazar con motivo) → **despacho** del guardalmacén contra existencia → comprobante con
cuatro firmas (solicita, autoriza, despacha, recibe).

Además: ingresos (compra con proveedor y orden de compra, donación, devolución, transferencia, inventario
inicial) con acta de recepción, ajustes por toma física/merma/vencimiento/daño, kardex por artículo,
alertas de existencia mínima y reportes (existencias valoradas por específico, consumo por unidad,
movimientos del período) en Excel y PDF.

## 2. Roles (`users.role`)
| Rol | Etiqueta | Puede |
|---|---|---|
| `admin` | Administración | Todo, incluidos usuarios, bitácora, integridad, unidades y específicos |
| `staff` | Guardalmacén | Artículos, ingresos, ajustes, despachos, reportes, proveedores |
| `operator` | Jefe de unidad | Aprobar o rechazar requisiciones **de su unidad** y crear las suyas |
| `user` | Solicitante | Crear y consultar sus requisiciones; ver el catálogo |

Cada usuario necesita `unidad_id` para pedir materiales. La visibilidad está en `Requisicion::scopeVisiblePara()`.

## 3. Dónde está cada cosa
- Rutas: `routes/almacen.php` (sistema), `routes/institutional.php` (núcleo del kit), `routes/web.php`.
- Controladores: `app/Http/Controllers/Almacen/`. Modelos: `app/Models/` (Articulo, Especifico, Unidad, Proveedor, Ingreso, Requisicion, Ajuste, Movimiento y sus detalles).
- **`App\Services\Inventario`**: única puerta para mover existencias (`entrada`, `salida`); escribe el kardex (`movimientos`) con el saldo resultante. Llamar siempre dentro de `DB::transaction()`. Nunca actualizar `articulos.existencia` ni `costo_promedio` a mano.
- `App\Services\Correlativo` (REQ/ING/AJU-año-0001), `AvisosAlmacen` (campana + correo del módulo notifications), `ExcelInstitucional` (Excel con el estilo del kit).
- Vistas: `resources/views/almacen/` (PDF en `almacen/pdf/`). Clases de formulario y tabla compartidas (`$inp`, `$lbl`, `$th`, `$td`) vía `View::share` en `AppServiceProvider`.
- Esquema: `database/migrations/2026_12_21_100000_create_almacen_tables.php`. Demo: `database/seeders/AlmacenSeeder.php`.
- Menú, roles, eventos de aviso y accesos rápidos: `config/institutional.php`.

## 4. Login con Directorio Activo (LDAP)
- Configuración en `.env` (`LDAP_*`, valores de la Asamblea: `asamblea.gob.sv:389`, dominio `ASAMBLEA`); el
  módulo se carga con `mergeConfigFrom` en `AppServiceProvider::register()`. Diagnóstico: `php artisan ldap:check [usuario]`
  o Panel de control → «Directorio Activo».
- Usuarios con `auth_source = ldap` se validan **siempre primero contra el AD**; la copia local de su contraseña
  solo se acepta si el AD no responde (queda en la bitácora). Usuarios locales: contraseña propia y, si falla, AD.
- Sin `LDAP_AUTO_PROVISION`, la administración registra a cada usuario (origen «Directorio Activo», usuario = cuenta de red).
  Con alta automática, el rol es `LDAP_DEFAULT_ROLE` (solicitante) y la unidad se asigna si el departamento del AD
  coincide con el nombre de una unidad organizativa.

## 5. Micro-sistemas del kit que se conservan (`modules/`)
`notifications` (rutas cerradas con sesión y CSRF, a diferencia del kit), `mail-settings`, `mail-queue`,
`ldap-auth`, `integrity`, `auto-migrate`, `db-backup`. Se quitaron los demás y las páginas de muestra del kit.

## 6. Arranque local
```
php artisan serve --host=127.0.0.1 --port=8001      # http://127.0.0.1:8001
php artisan migrate:fresh --seed                      # reinicia con datos de demostración
npm run build                                         # tras agregar clases Tailwind nuevas en vistas
php bin/integridad-manifiesto.php                     # antes de cada commit que toque código
```
Usuarios de demostración: `admin@gob.sv / Admin1234!` (admin), `guardalmacen@gob.sv / Almacen2026!`,
`jefe.dti@gob.sv / Jefe2026!`, `jefe.com@gob.sv / Jefe2026!`, `solicitante.dti@gob.sv / Solicita2026!`.

## 7. Convenciones
- Commits en español, formato convencional: `feat(scope):`, `fix(scope):`, etc.
- No crear más `.md`: contexto aquí, avance en `ESTADO.md`.
- Diseño: solo componentes y paleta del kit (`<x-ribbon-panel>`, `<x-ui.*>`, Deep Slate `#0F172A`, botón `#0F2744`).
- Seguridad: cada instalación genera su `APP_KEY` (`.env.example` la trae vacía); no versionar `.env` ni credenciales reales.
