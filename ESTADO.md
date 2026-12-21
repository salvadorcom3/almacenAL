# ESTADO — almacenAL

> **Regla:** antes de cerrar la sesión del día, el agente actualiza este archivo con lo terminado y lo pendiente. Contexto del sistema: `AGENTS.md`.

## Sesión 2026-12-21 (versión 1.0.0, primera entrega local)
### Terminado
- Proyecto creado en `/home/jose/proyectos/almacenAL` desde `web-institucional-UI-KIT` 2.2.0, sin los micro-sistemas que no aplican ni las páginas de muestra.
- Esquema del almacén: unidades, específicos (rubro 541), proveedores, artículos, ingresos, requisiciones, ajustes y kardex (`movimientos`) con costo promedio ponderado.
- Flujo completo requisición → aprobación por jefatura de la unidad → despacho contra existencia, con avisos en campana y comprobante PDF con firmas.
- Ingresos con acta de recepción PDF (compra exige proveedor y orden de compra), ajustes por toma física, kardex por artículo en pantalla, Excel y PDF, código de barras Code 128 del artículo.
- Reportes: existencias valoradas (Excel/PDF), consumo por unidad y movimientos del período (Excel).
- Buscador del topbar sobre artículos, requisiciones e ingresos; padrón de usuarios con unidad organizativa; roles renombrados.
- Seguridad respecto del kit: `/notifications/*` exige sesión y CSRF; usuarios y bitácora solo para admin; login sin credenciales precargadas ni enlace al showcase; `APP_KEY` propia.
- Probado por HTTP con los cuatro roles (todas las páginas y permisos), validación de existencia insuficiente, costo promedio y exportaciones; revisión visual con Chrome headless.

- Pie de página, login y correos: «Desarrollado por salvadorcom3» (`DEVELOPER_NAME`).
- Panel de control → «Imagen institucional»: cambiar el ícono de la sidebar (600×200, PNG/WebP) y el hero del login (1600×1600, JPG/WebP/PNG) con vista previa y validación de medidas. SVG admitido: se limpia al subirlo (sin scripts, eventos, enlaces externos ni entidades XML) y se valida su proporción; en Apache se sirve además con CSP.
- Login con Directorio Activo de la Asamblea (`asamblea.gob.sv`): configuración del módulo cargada, usuarios AD validados primero contra el AD (copia local solo si el AD cae), aviso en el login, origen Local/AD al editar usuarios y pestaña «Directorio Activo» en el Panel de control para probar conexión y cuentas. Probado contra el AD real con una cuenta válida (ingreso correcto y unidad asignada por departamento, comparación sin tildes), una inexistente (rechazada) y con el AD simulado caído.
- Repositorio público en GitHub; se quitaron del código los comentarios de autor del kit (el crédito al kit, licencia MIT, queda en AGENTS.md).
- Código de barras del fabricante (segundo código de cada artículo, `articulos.codigo_barras`, único): pantalla «Captura con lector» (`/articulos/captura`, admin y guardalmacén) que busca lo escaneado por cualquiera de los dos códigos y, si no existe, permite asignarlo a un artículo sin código o crear el artículo con él; campo en el formulario del artículo (Enter del lector no envía), búsqueda por código de barras en catálogo y topbar, y ambos códigos en el kardex. Probado por HTTP (asignar, duplicado, choque con código del sistema, crear, permisos).

### Pendiente
- Probar la captura con la pistola física. Siguiente paso posible: escanear en las líneas de ingresos, despachos y toma física.
- Registrar al resto de usuarios con origen «Directorio Activo».
- Pedir a TI una cuenta de servicio de solo lectura (`LDAP_SERVICE_USER`) para el buscador del alta de usuarios.
- Verificar los códigos y nombres de los específicos del rubro 541 con la Unidad Financiera Institucional (están como referencia).
- Anulación de ingresos y de despachos con reverso en kardex (hoy solo se anulan requisiciones no despachadas).
- Importar el catálogo e inventario inicial real desde Excel (se puede reusar `excel-import` del kit).
- Cierre mensual (bloquear movimientos de meses cerrados) y firma electrónica del comprobante.
- Revisar en tablet/celular; foto del edificio para el login (`public/images/login-hero.jpg`).
- Repositorio público (desde 2026-12-21): github.com/salvadorcom3/almacenAL (rama main). Se sube cuando el usuario pide «actualiza el repo».
