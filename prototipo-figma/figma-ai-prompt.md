# Prompt para Figma AI — Horas Hombre

Copia y pega el siguiente prompt en Figma AI o Figma Make. Está basado en la navegación y los módulos que existen en la aplicación. El prototipo HTML de esta carpeta usa datos de ejemplo y sirve como referencia visual y de interacciones; no está conectado a la API.

---

## Prompt

Diseña un prototipo web responsive y navegable en español para **Horas Hombre**, una aplicación interna de control de producción, registro de horas y reportes para una empresa de ingeniería. Es un panel administrativo de escritorio, adaptable a tablet y móvil. Mantén un estilo profesional, claro, funcional y sobrio; evita gradientes decorativos, ilustraciones genéricas y tarjetas excesivamente redondeadas.

### Identidad visual y sistema

- Usa una interfaz clara: fondo general gris muy claro `#FAFAFB`, superficies blancas, texto principal `#343A40`, texto secundario `#6C757D`, bordes `#E9ECEF`.
- Azul de acción y foco: `#1890FF`; azul pálido para fondos de selección: `#E8F4FF`.
- Verde de éxito `#52C41A`, amarillo de advertencia `#FAAD14`, rojo de error `#FF4D4F`.
- Tipografía sans-serif legible (Inter o una equivalente disponible). Jerarquía compacta, títulos claros y tablas densas pero respirables.
- Grid de 8 px, radios entre 6 y 12 px, sombras sutiles. Botones, campos y enlaces deben tener estados hover, focus, disabled y active accesibles.
- Mantén contraste AA, etiquetas visibles en formularios, foco de teclado y no uses solo color para comunicar estados.
- No inventes un logotipo. Usa un wordmark textual “Horas Hombre” y un icono geométrico sencillo de producción/tiempo.

### Estructura principal

Crea un shell de aplicación consistente con:

1. **Barra lateral izquierda** blanca, fija en escritorio, plegable en móvil, con identidad “Horas Hombre” y navegación agrupada:
   - **Producción:** Horas Hombre, Horas Inspector, Horas Máquina, Novedades, Calendario novedades.
   - **Reportes:** Horas Inspector, Horas Hombre, Horas por proyecto, Horas Hombre SAP, Reporte novedades, Disponibilidad, Alertas diarias.
   - **Parámetros:** Personal, Máquinas, Proyectos, Labores, Actividades, Inspector, Novedades, Cargos.
   - **Configuración:** Usuarios, Horarios, Festivos, Inspectores.
2. **Barra superior** con título/breadcrumb de la vista, búsqueda, notificaciones, avatar y menú de usuario.
3. **Área de contenido** con títulos de página, descripción breve, filtros, acciones y contenido principal. En móvil, reemplaza la barra lateral por un menú desplegable.

### Pantallas y flujos

Diseña estas vistas enlazadas desde la barra lateral:

1. **Inicio / Dashboard:** filtros de fecha, proyecto, labor y operario; tarjetas KPI para horas hombre, proyecto con más horas, proyectos, operarios, labores y horas máquina; gráficos comparativos de horas por proyecto y labor; tabla de registros recientes.
2. **Horas Hombre:** tabla de registros con fecha, colaborador, proyecto, labor, actividad, horas y estado; filtros por periodo, proyecto y colaborador; búsqueda; paginación; botón “Registrar horas” que abre un modal con formulario validable. Incluye acciones de ver/editar y estados vacíos.
3. **Horas Inspector:** registro y reporte de horas de inspección, con filtros, totales y tabla.
4. **Horas Máquina:** registro de horas de equipo, proyecto, operario y duración; filtros y tabla.
5. **Novedades y Calendario novedades:** registro de novedades operativas y una vista calendario mensual con indicadores de día.
6. **Reportes:** horas por mes/proyecto, horas de inspector, reporte SAP, novedades, disponibilidad y alertas diarias. Usa filtros visibles, resumen de resultados, tablas y acciones de exportar. No presentes datos de demostración como datos reales.
7. **Parámetros:** vistas CRUD coherentes para personal, máquinas, proyectos, labores, actividades, inspectores, novedades y cargos. Cada una debe tener tabla, búsqueda, filtros aplicables, acción de alta/edición y confirmación de guardado.
8. **Configuración:** usuarios, horarios laborales y festivos; formularios simples con validación y estados habilitado/deshabilitado.

### Interacciones del prototipo

- Los enlaces de navegación cambian de vista y actualizan título y elemento activo.
- Los filtros y búsqueda filtran las filas de ejemplo y permiten limpiar la selección.
- “Registrar” / “Nuevo” abre un modal; validar los campos requeridos, mostrar confirmación y añadir la fila localmente.
- Los botones de exportar pueden mostrar una confirmación visual de demostración.
- Mostrar estados de carga, error y vacío de forma diseñada; no simular integración, inicio de sesión real ni guardado en un servidor.
- Las tablas deben tener encabezados claros, orden visual consistente y ser desplazables horizontalmente en móvil.

Prioriza una experiencia utilizable sobre la cantidad de pantallas. Mantén los componentes, espaciado, navegación y patrones de tabla/formulario consistentes en todo el prototipo. Genera primero el dashboard, Horas Hombre, Horas Máquina, Reportes, Parámetros y Configuración; permite navegar a los módulos restantes con pantallas CRUD reutilizables.

---

## Cómo usar los archivos incluidos

- Usa este prompt como entrada para Figma AI / Figma Make.
- Abre `prototype.html` en un navegador para revisar un ejemplo funcional navegable sin instalar dependencias.
- `ui-kit.css` contiene variables y componentes reutilizables. Sus estilos son una referencia visual independiente, no una hoja conectada a la aplicación productiva.
