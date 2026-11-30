import { driver } from 'driver.js';
import 'driver.js/dist/driver.css';
import '../css/ayuda-tours.css';

const TOURS = {
    'albaranes-create': [
        {
            element: '#albaran_cliente_id',
            popover: {
                title: '1. Cliente del albarán',
                description: 'Al elegir el cliente, el sistema carga automáticamente sus bolsas globales con saldo disponible y sus pedidos pendientes de facturar.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#numero',
            popover: {
                title: '2. Nº de Albarán',
                description: 'Se propone automáticamente según el correlativo configurado en la sede activa, aunque puedes ajustarlo manualmente si hace falta.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#fecha',
            popover: {
                title: '3. Fecha de emisión',
                description: 'Fecha oficial del albarán que quedará registrada en el historial y en el PDF.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#estado',
            popover: {
                title: '4. Estado inicial',
                description: 'Define si nace como Pendiente, Comprometido o Facturado para controlar el consumo en bolsas y indicadores.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#ot',
            popover: {
                title: '5. Centro de Coste (CC) y selector rápido',
                description: 'Introduce el código CC o selecciónalo desde este selector para imputar el trabajo al centro de coste correcto.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#pedido_cliente',
            popover: {
                title: '6. Referencia de pedido / Título',
                description: 'Indica opcionalmente el nº de pedido del cliente y el título breve del albarán.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#albaran_importe_total',
            popover: {
                title: '7. Importe Total (€)',
                description: 'Se calcula automáticamente al sumar las líneas de abajo, aunque también puedes ajustarlo manualmente si no añades líneas.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#btn-add-imputacion-row',
            popover: {
                title: '8. Imputar a Bolsa Global',
                description: 'Añade una fila para asignar importe a una o varias bolsas del cliente. Desde cada bolsa puedes pulsar Añadir línea para detallar qué facturas con cargo a ella.',
                side: 'left',
                align: 'start',
            },
        },
        {
            element: '#btn-add-imputacion-pedido-row',
            popover: {
                title: '9. Imputar a Pedido de Cliente',
                description: 'Al seleccionar un pedido, sus líneas se cargan automáticamente abajo para que ajustes unidades, margen y total en este albarán.',
                side: 'left',
                align: 'start',
            },
        },
        {
            element: '#albaran-lineas-panel',
            popover: {
                title: '10. Líneas a Facturar en este Albarán',
                description: 'Ajusta nombre, medida, unidades, precio unitario, margen (%) y total de cada concepto, o añade nuevas líneas libres o vinculadas a una bolsa.',
                side: 'top',
                align: 'start',
            },
        },
        {
            element: '#imputaciones-status-box',
            popover: {
                title: '11. Cuadre económico en tiempo real',
                description: 'Muestra el Total Imputado y el Pendiente de asignar. El sistema avisa si alguna bolsa o pedido supera su saldo disponible.',
                side: 'top',
                align: 'start',
            },
        },
        {
            element: '#btn-submit-albaran',
            popover: {
                title: '12. Guardar Albarán e Imputar',
                description: 'Se habilita cuando el pendiente de asignar es 0,00 €. Al guardar descuenta los saldos y genera el PDF.',
                side: 'top',
                align: 'end',
            },
        },
    ],
    'presupuestos-create': [
        {
            element: '#cliente_id',
            popover: {
                title: '1. Cliente del presupuesto',
                description: 'Selecciona el cliente industrial al que va dirigida la oferta económica.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#numero',
            popover: {
                title: '2. Número y Fecha',
                description: 'Se autogenera según el correlativo de presupuestos de la sede; puedes ajustar fecha y validez.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#titulo',
            popover: {
                title: '3. Título descriptivo',
                description: 'Resume el alcance del trabajo. Si activas la portada, aparecerá destacado en la primera página del PDF.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#btn_toggle_portada',
            popover: {
                title: '4. Generar portada (opcional)',
                description: 'Activa o desactiva una página inicial de portada corporativa para el documento PDF.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#ot',
            popover: {
                title: '5. Centro de Coste (CC) y contactos',
                description: 'Elige un CC frecuente o escríbelo en esta pantalla, e indica solicitante, destinatario y exclusiones si procede.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#switchDescripcionGeneral',
            popover: {
                title: '6. Descripción general opcional',
                description: 'Activa este interruptor para redactar una memoria o descripción técnica amplia previa al desglose económico.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '#item_descripcion',
            popover: {
                title: '7. Campos de nueva partida',
                description: 'Rellena Descripción, Cantidad, Medida, Precio unitario y Margen %.',
                side: 'top',
                align: 'start',
            },
        },
        {
            element: '#btn_agregar_item',
            popover: {
                title: '8. Agregar línea a la tabla',
                description: 'Pulsa aquí para incorporar la partida al listado inferior, donde podrás editarla o eliminarla.',
                side: 'left',
                align: 'start',
            },
        },
        {
            element: '#items_total',
            popover: {
                title: '9. Resumen económico',
                description: 'Calcula automáticamente el subtotal y el total del presupuesto sumando todas las líneas añadidas.',
                side: 'top',
                align: 'end',
            },
        },
        {
            element: '#btn-submit-form',
            popover: {
                title: '10. Guardar Presupuesto',
                description: 'Guarda la oferta. Desde su ficha podrás generar PDF, crear revisiones, Bolsas Globales o Pedidos de Cliente.',
                side: 'top',
                align: 'end',
            },
        },
    ],
    'inventario-movimientos': [
        {
            element: '.inventory-hero-actions a[href*="clases"]',
            popover: { title: '1. Botón Clases de Inventario', description: 'Gestiona las categorías del catálogo (EPI, Herramientas, Consumibles...).', side: 'bottom', align: 'end' },
        },
        {
            element: '.inventory-hero-actions a[href*="almacenes"]',
            popover: { title: '2. Botón Almacenes', description: 'Crea o edita las ubicaciones logísticas de la sede activa.', side: 'bottom', align: 'end' },
        },
        {
            element: '.inventory-hero-actions a[href*="acciones"]',
            popover: { title: '3. Botón Historial / historial de almacén', description: 'Audita todas las entradas, salidas y traslados realizados.', side: 'bottom', align: 'end' },
        },
        {
            element: '.inventory-top-grid',
            popover: { title: '4. Tarjetas de resumen de Stock', description: 'Muestran total de referencias, alertas de stock bajo/crítico y almacenes operativos.', side: 'bottom', align: 'start' },
        },
        {
            element: '.btn-op--new-product',
            popover: { title: '5. Botón Nuevo producto', description: 'Crea un artículo maestro en el catálogo y define si lleva variantes (tallas, modelos) y stock mínimo.', side: 'left', align: 'start' },
        },
        {
            element: '.btn-op--entrada',
            popover: { title: '6. Botón Nueva entrada', description: 'Suma unidades a un almacén concreto (por compra, devolución o reposición).', side: 'left', align: 'start' },
        },
        {
            element: '.btn-op--salida',
            popover: { title: '7. Botón Nueva salida', description: 'Descuenta unidades del almacén indicando trabajador receptor, OT y entrega EPI si aplica.', side: 'left', align: 'start' },
        },
        {
            element: 'a[href*="traslado"]',
            popover: { title: '8. Botón Trasladar entre almacenes', description: 'Mueve existencias de un almacén origen a otro destino dentro de la sede.', side: 'left', align: 'start' },
        },
        {
            element: 'a[href*="informes"]',
            popover: { title: '9. Botón Centro de Informes CSV', description: 'Genera y descarga informes filtrados de stock, entradas, salidas y traslados.', side: 'left', align: 'start' },
        },
        {
            element: '#descripcion',
            popover: { title: '10. Buscador y filtros', description: 'Filtra por descripción o código, clase o almacén y pulsa el botón Buscar.', side: 'top', align: 'start' },
        },
        {
            element: '.inventory-table thead',
            popover: { title: '11. Columnas de la tabla', description: 'Código, Nombre, Descripción y Variantes, Clase, Almacén, Stock actual, Estado y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.inventory-table tbody tr:first-child',
            popover: { title: '12. Botones de fila y ventana de Variantes', description: 'Pulsa "Ver variantes" para abrir el desglose de tallas y modelos (incluye su propia guía ?), o usa los iconos para Ver ficha, Editar o Eliminar (con confirmación).', side: 'top', align: 'start' },
        },
    ],
    'documentos-create': [
        {
            element: '#tipo_documento_select',
            popover: {
                title: '1. Tipo de documento',
                description: 'Elige la categoría correcta (albarán, factura, RRHH, PRL...) para activar las reglas de detección y clasificación.',
                side: 'bottom',
                align: 'start',
            },
        },
        {
            element: '.docs-dropzone',
            popover: {
                title: '2. Arrastra o selecciona archivos',
                description: 'Sube uno o varios PDF, JPG, PNG o XML. Si el PDF tiene texto seleccionable, el sistema extraerá fecha, número, OT y cliente automáticamente.',
                side: 'bottom',
                align: 'center',
            },
        },
        {
            element: '#docs-meta-card',
            popover: {
                title: '3. Metadatos y vinculación RRHH',
                description: 'Revisa la fecha, número, OT y cliente (o trabajador e ID RRHH en documentos de personal); si los datos detectados no encajan, puedes descartarlos con el botón de limpiar.',
                side: 'top',
                align: 'start',
            },
        },
        {
            element: '.docs-upload-assistant button[type="submit"]',
            popover: {
                title: '4. Cargar Documento',
                description: 'Guarda los archivos en el repositorio documental y registra el movimiento en el historial.',
                side: 'top',
                align: 'end',
            },
        },
    ],
    'clientes-index': [
        {
            element: '.clientes-add-btn',
            popover: { title: '1. Botón Añadir Cliente', description: 'Abre el formulario para dar de alta una nueva empresa industrial en la sede activa.', side: 'left', align: 'start' },
        },
        {
            element: '.clientes-search-box input',
            popover: { title: '2. Campo de búsqueda', description: 'Escribe razón social, CIF/NIF, localidad o persona de contacto.', side: 'bottom', align: 'start' },
        },
        {
            element: '.clientes-search-btn',
            popover: { title: '3. Botón Ejecutar Búsqueda', description: 'Aplica el filtro de texto sobre la cartera de clientes.', side: 'bottom', align: 'start' },
        },
        {
            element: '.clientes-tabs',
            popover: { title: '4. Pestañas Todos / Favoritos', description: 'Alterna entre el listado completo de clientes o solo tus clientes marcados como favoritos.', side: 'bottom', align: 'start' },
        },
        {
            element: '.clientes-table thead',
            popover: { title: '5. Columnas de la tabla', description: 'Nombre del Cliente Industrial, CIF / Ident., Sede Principal, Persona de Contacto, OTS Asignadas (presupuestos, pedidos y albaranes) y Gestión.', side: 'top', align: 'start' },
        },
        {
            element: '.clientes-table tbody tr:first-child .cliente-favorite-btn',
            popover: { title: '6. Botón Favorito (estrella)', description: 'Marca o desmarca el cliente como favorito para acceder rápido desde la pestaña Favoritos.', side: 'left', align: 'start' },
        },
        {
            element: '.clientes-table tbody tr:first-child .cliente-expediente-btn',
            popover: { title: '7. Botón Ver expediente', description: 'Abre la ficha 360º del cliente con todos sus presupuestos, pedidos y albaranes.', side: 'left', align: 'start' },
        },
        {
            element: '.clientes-table tbody tr:first-child .cliente-actions a[href*="edit"]',
            popover: { title: '8. Botón Editar cliente', description: 'Abre la edición de datos fiscales, dirección y persona de contacto.', side: 'left', align: 'start' },
        },
        {
            element: '.clientes-table tbody tr:first-child .cliente-actions button[data-delete-cliente], .clientes-table tbody tr:first-child .cliente-actions',
            popover: { title: '9. Botón Eliminar (con ventana)', description: 'Elimina el cliente: si tiene documentos vinculados abre una ventana de aviso explicando el motivo, y si no, una ventana de confirmación.', side: 'left', align: 'end' },
        },
    ],
    'clientes-create': [
        {
            element: '#empresa_nombre',
            popover: { title: '1. Nombre de la empresa', description: 'Introduce la razón social o nombre comercial del cliente (obligatorio).', side: 'bottom', align: 'start' },
        },
        {
            element: '#cif_nif',
            popover: { title: '2. CIF / NIF', description: 'Identificación fiscal del cliente para presupuestos, pedidos y albaranes.', side: 'bottom', align: 'start' },
        },
        {
            element: '#direccion',
            popover: { title: '3. Dirección fiscal', description: 'Calle, número o polígono industrial que aparecerá en los documentos PDF.', side: 'bottom', align: 'start' },
        },
        {
            element: '#localidad',
            popover: { title: '4. Localidad', description: 'Municipio o población del cliente.', side: 'bottom', align: 'start' },
        },
        {
            element: '#provincia',
            popover: { title: '5. Provincia', description: 'Provincia de la sede fiscal del cliente.', side: 'bottom', align: 'start' },
        },
        {
            element: '#codigo_postal',
            popover: { title: '6. Código Postal', description: 'Código postal de la dirección fiscal.', side: 'bottom', align: 'start' },
        },
        {
            element: '#telefono',
            popover: { title: '7. Teléfono', description: 'Teléfono principal de contacto comercial o administración.', side: 'top', align: 'start' },
        },
        {
            element: '#email',
            popover: { title: '8. Correo electrónico', description: 'Email de contacto para envío de ofertas y albaranes.', side: 'top', align: 'start' },
        },
        {
            element: '#persona_contacto',
            popover: { title: '9. Persona de contacto', description: 'Nombre del interlocutor habitual en la empresa.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '10. Guardar cliente', description: 'Registra el cliente en la sede activa para poder ofertarle y facturarle.', side: 'top', align: 'end' },
        },
    ],
    'clientes-edit': [
        {
            element: '#empresa_nombre',
            popover: { title: '1. Razón social', description: 'Actualiza el nombre comercial o razón social del cliente.', side: 'bottom', align: 'start' },
        },
        {
            element: '#cif_nif',
            popover: { title: '2. CIF / NIF', description: 'Corrige o actualiza el identificador fiscal.', side: 'bottom', align: 'start' },
        },
        {
            element: '#direccion',
            popover: { title: '3. Dirección', description: 'Modifica la dirección fiscal que se imprimirá en futuros PDFs.', side: 'bottom', align: 'start' },
        },
        {
            element: '#localidad',
            popover: { title: '4. Localidad, Provincia y CP', description: 'Actualiza la localidad, provincia y código postal sin alterar los documentos ya emitidos.', side: 'bottom', align: 'start' },
        },
        {
            element: '#persona_contacto',
            popover: { title: '5. Persona de contacto y Cargo', description: 'Actualiza el nombre y el cargo del interlocutor habitual.', side: 'top', align: 'start' },
        },
        {
            element: '#telefono',
            popover: { title: '6. Teléfono y Email', description: 'Actualiza el teléfono y el correo electrónico de contacto.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '7. Guardar cambios', description: 'Aplica las modificaciones en la ficha del cliente.', side: 'top', align: 'end' },
        },
    ],
    'clientes-show': [
        {
            element: '.btn-nuevo-presupuesto',
            popover: { title: '1. Botón Nuevo Presupuesto directo', description: 'Crea un presupuesto ya preseleccionado para este cliente y vuelve automáticamente a su ficha al guardar.', side: 'left', align: 'start' },
        },
        {
            element: '.cliente-show-tabs',
            popover: { title: '2. Pestañas Presupuestos / Pedidos / Albaranes', description: 'Alterna el historial inferior para consultar presupuestos, pedidos o albaranes de este cliente.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cliente-show-search-field--wide input',
            popover: { title: '3. Buscador de texto / OT', description: 'Filtra el listado activo por número de documento, título, OT o descripción.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cliente-show-search-form input[type="date"]',
            popover: { title: '4. Rango de fechas (Desde / Hasta)', description: 'Acota los documentos emitidos entre dos fechas concretas.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cliente-show-search-form select',
            popover: { title: '5. Filtro por estado', description: 'Filtra por estado del documento (Pendiente, Aceptado, Comprometido, Facturado...).', side: 'bottom', align: 'start' },
        },
        {
            element: '.cliente-show-search-actions',
            popover: { title: '6. Botones Filtrar y Restablecer', description: 'Aplica los criterios seleccionados o limpia el formulario con Restablecer.', side: 'bottom', align: 'end' },
        },
        {
            element: '.cliente-show-table thead',
            popover: { title: '7. Columnas de la tabla', description: 'Muestra OT, Nº de documento, Fecha, Descripción/Origen, Estado, Total y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.cliente-show-table tbody tr:first-child',
            popover: { title: '8. Acciones rápidas de fila', description: 'Abre el detalle del documento, previsualiza su PDF o edita directamente desde la fila.', side: 'top', align: 'start' },
        },
    ],
    'presupuestos-index': [
        {
            element: '.presupuestos-create-btn',
            popover: { title: '1. Botón Nuevo Presupuesto', description: 'Inicia una nueva oferta económica para un cliente de la sede activa.', side: 'bottom', align: 'end' },
        },
        {
            element: 'a[href*="centros-costes"]',
            popover: { title: '2. Botón Centros de Coste', description: 'Gestiona el catálogo de códigos CC frecuentes para agilizar la carga de ofertas.', side: 'bottom', align: 'end' },
        },
        {
            element: 'a[href*="correlativo"]',
            popover: { title: '3. Botón Ajustar Correlativo', description: 'Configura la máscara y numeración automática de presupuestos.', side: 'bottom', align: 'end' },
        },
        {
            element: '.presupuestos-kpis',
            popover: { title: '4. Tarjetas de resumen superiores', description: 'Muestran el total de presupuestos, aceptados, pendientes e importe acumulado en la sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuestos-search-form input[name="search"]',
            popover: { title: '5. Buscador principal', description: 'Busca por número de presupuesto, título, cliente o Centro de Coste (CC).', side: 'bottom', align: 'start' },
        },
        {
            element: '#fecha_desde',
            popover: { title: '6. Fecha Desde y Hasta', description: 'Acota el rango de fechas de emisión de los presupuestos.', side: 'bottom', align: 'start' },
        },
        {
            element: '#estado',
            popover: { title: '7. Filtro por Estado', description: 'Filtra entre Pendiente, Aceptado, Rechazado o Pedido pendiente.', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuestos-search-btn',
            popover: { title: '8. Botones Buscar y Limpiar', description: 'Ejecuta la búsqueda o restablece todos los filtros.', side: 'bottom', align: 'end' },
        },
        {
            element: '.presupuestos-card__meta',
            popover: { title: '9. Contadores de resultados', description: 'Indica cuántos presupuestos coinciden con tu búsqueda y la página actual.', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuestos-table thead',
            popover: { title: '10. Columnas de la tabla', description: 'Número, Título, Fecha, Cliente, CC, Total, Estado y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.presupuestos-table tbody tr:first-child .presupuesto-action-btn--view',
            popover: { title: '11. Ver ficha del presupuesto', description: 'Abre el detalle completo con partidas, PDF, revisiones y pedidos/bolsas generados.', side: 'left', align: 'start' },
        },
        {
            element: '.presupuestos-table tbody tr:first-child .presupuesto-action-btn--edit',
            popover: { title: '12. Editar presupuesto', description: 'Modifica líneas o datos mientras no tenga un pedido asociado.', side: 'left', align: 'start' },
        },
        {
            element: '.presupuestos-table tbody tr:first-child .presupuesto-action-btn--order',
            popover: { title: '13. Crear Pedido desde presupuesto', description: 'Convierte directamente la oferta en un Pedido de Cliente si no ha sido rechazado.', side: 'left', align: 'start' },
        },
        {
            element: '.presupuestos-table tbody tr:first-child .presupuesto-action-btn--state',
            popover: { title: '14. Menú de estado y Eliminar (con aviso de confirmación)', description: 'Cambia el estado rápido (Pendiente, Aceptado, Rechazado, Pedido pendiente) o pulsa Eliminar (mostrará un aviso si ya tiene pedidos, o confirmación si se puede borrar).', side: 'left', align: 'end' },
        },
    ],
    'presupuestos-edit': [
        {
            element: '#cliente_id',
            popover: { title: '1. Cliente', description: 'Cliente destinatario del presupuesto.', side: 'bottom', align: 'start' },
        },
        {
            element: '#numero',
            popover: { title: '2. Número y Fecha', description: 'Ajusta el código correlativo o la fecha del documento.', side: 'bottom', align: 'start' },
        },
        {
            element: '#titulo',
            popover: { title: '3. Título y Portada', description: 'Modifica el título y activa o desactiva la portada corporativa del PDF.', side: 'bottom', align: 'start' },
        },
        {
            element: '#ot',
            popover: { title: '4. Centro de Coste (CC) y Contactos', description: 'Actualiza el Centro de Coste, el selector de frecuentes, solicitante, destinatario y exclusiones.', side: 'bottom', align: 'start' },
        },
        {
            element: '#switchDescripcionGeneral',
            popover: { title: '5. Descripción general opcional', description: 'Activa o edita el texto descriptivo previo al desglose de partidas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#item_descripcion',
            popover: { title: '6. Campos de línea', description: 'Introduce descripción, cantidad, medida, precio y margen.', side: 'top', align: 'start' },
        },
        {
            element: '#btn_agregar_item',
            popover: { title: '7. Agregar línea a la tabla', description: 'Añade la partida al listado, donde cada fila tiene botones para editar o eliminar.', side: 'left', align: 'start' },
        },
        {
            element: '#items_total',
            popover: { title: '8. Totales calculados', description: 'Muestra subtotal y total actualizado en tiempo real.', side: 'top', align: 'end' },
        },
        {
            element: '#btn-submit-form',
            popover: { title: '9. Guardar cambios', description: 'Guarda el presupuesto editado y recalcula sus totales.', side: 'top', align: 'end' },
        },
    ],
    'presupuestos-show': [
        {
            element: '#dropdownMenuButton',
            popover: { title: '1. Botón PDF del presupuesto', description: 'Despliega opciones para previsualizar o descargar el PDF oficial (con o sin portada).', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuesto-detail-header__actions a[href*="edit"]',
            popover: { title: '2. Botón Editar', description: 'Abre la edición del presupuesto si aún permite cambios.', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuesto-detail-header__actions a[href*="revision"]',
            popover: { title: '3. Botón Crear Revisión', description: 'Genera una nueva versión numerada conservando las líneas actuales.', side: 'bottom', align: 'start' },
        },
        {
            element: '.presupuesto-detail-header__actions a[href*="bolsas/create"]',
            popover: { title: '4. Botón Crear Pedido Bolsa', description: 'Convierte este presupuesto en una Bolsa Global para ir imputando albaranes.', side: 'bottom', align: 'end' },
        },
        {
            element: '.presupuesto-detail-header__actions a[href*="pedidos-clientes/create"]',
            popover: { title: '5. Botón Crear Pedido Cliente', description: 'Genera un pedido de cliente cerrado con sus líneas importadas.', side: 'bottom', align: 'end' },
        },
        {
            element: '.clean-card',
            popover: { title: '6. Tarjeta resumen del presupuesto', description: 'Muestra cliente, fecha, CC, validez, estado actual y total económico.', side: 'bottom', align: 'start' },
        },
        {
            element: '.clean-tabs',
            popover: { title: '7. Barra de pestañas', description: 'Alterna entre las partidas del presupuesto, los pedidos/bolsas vinculados y el historial de revisiones.', side: 'bottom', align: 'start' },
        },
        {
            element: '#articulos',
            tabClick: '#articulos-tab',
            popover: { title: '8. Pestaña 1: Partidas del presupuesto', description: 'Tabla con descripción, cantidad, medida, precio unitario, margen e importe de cada línea.', side: 'top', align: 'start' },
        },
        {
            element: '#pedidos',
            tabClick: '#pedidos-tab',
            popover: { title: '9. Pestaña 2: Pedidos y Bolsas vinculados', description: 'Listado de pedidos de cliente y bolsas nacidos de esta oferta.', side: 'top', align: 'start' },
        },
        {
            element: '#historial',
            tabClick: '#historial-tab',
            popover: { title: '10. Pestaña 3: Historial de revisiones', description: 'Trazabilidad de versiones anteriores y revisiones posteriores.', side: 'top', align: 'start' },
        },
    ],
    'presupuestos-centros-costes': [
        {
            element: '#codigo',
            popover: { title: '1. Código corto del CC', description: 'Introduce un código único (ej. 426) que aparecerá en los selectores rápidos.', side: 'bottom', align: 'start' },
        },
        {
            element: '#descripcion',
            popover: { title: '2. Descripción del CC', description: 'Nombre o área identificativa del centro de coste.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '3. Guardar Centro de Coste', description: 'Añade el nuevo CC al catálogo de la sede.', side: 'top', align: 'end' },
        },
        {
            element: 'table thead',
            popover: { title: '4. Columnas de la tabla', description: 'Muestra Código, Descripción, Fecha de alta y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: 'table tbody tr:first-child',
            popover: { title: '5. Eliminar CC', description: 'Permite borrar códigos que ya no se usen en la sede.', side: 'top', align: 'end' },
        },
    ],
    'presupuestos-correlativo': [
        {
            element: '.corr-stats',
            popover: { title: '1. 4 Tarjetas de estado actual', description: 'Muestra Formato actual, Máximo usado, Documentos con este formato y Ajuste manual de administrador activo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#formato',
            popover: { title: '2. Formato base', description: 'Usa ceros (ej. PR-26-0000) para indicar la posición y longitud del contador automático.', side: 'bottom', align: 'start' },
        },
        {
            element: '#next',
            popover: { title: '3. Siguiente número', description: 'Define el número exacto con el que continuará la serie.', side: 'bottom', align: 'start' },
        },
        {
            element: '#preview_ejemplo',
            popover: { title: '4. Vista previa en vivo y Guardar', description: 'Comprueba el código resultante en esta pantalla antes de guardar.', side: 'bottom', align: 'start' },
        },
    ],
    'pedidos-clientes-index': [
        {
            element: '.pedidos-clientes-header__actions',
            popover: { title: '1. Nuevo Pedido de Cliente', description: 'Inicia un pedido de cliente vinculado a un presupuesto o de creación directa.', side: 'left', align: 'start' },
        },
        {
            element: '.pedidos-clientes-stats',
            popover: { title: '2. Tarjetas de resumen de Pedidos', description: 'Muestra total de pedidos, pedidos pendientes/en curso e importe pendiente de facturar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.pedidos-search-card',
            popover: { title: '3. Buscador y filtros', description: 'Filtra por nº pedido, referencia interna, cliente, presupuesto, fechas o estado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.pedidos-clientes-table thead',
            popover: { title: '4. Columnas de la tabla', description: 'Doc., Pedido-cliente, Nº-Ref-Interna, Presupuesto origen, Bolsa, Cliente, CC, Fecha, Estado, Albarán asociado, Facturación y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.pedidos-clientes-table tbody tr:first-child',
            popover: { title: '5. Botones de fila y ventanas', description: 'Abre el visor del documento PDF adjunto (incluye su propia guía ?), consulta albaranes vinculados, edita el pedido, cambia su estado o elimina (con ventana de bloqueo/confirmación).', side: 'top', align: 'start' },
        },
    ],
    'pedidos-clientes-create': [
        {
            element: '#presupuesto_id',
            popover: { title: '1. Presupuesto origen (opcional)', description: 'Si seleccionas un presupuesto, se cargan automáticamente sus datos, cliente y partidas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#id_cliente',
            popover: { title: '2. Cliente, Nº Pedido, Fecha y CC', description: 'Indica el cliente, número de pedido, referencia manual, fecha y CC.', side: 'bottom', align: 'start' },
        },
        {
            element: '#line_descripcion',
            popover: { title: '3. Constructor de líneas del pedido', description: 'Rellena descripción, cantidad, medida, precio y margen y pulsa el botón para añadir partidas a la tabla.', side: 'top', align: 'start' },
        },
        {
            element: '#summary-total',
            popover: { title: '4. Resumen y límite de bolsa', description: 'Muestra base e importe total del pedido, avisando en esta pantalla si hay tope económico asociado.', side: 'top', align: 'end' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar Pedido', description: 'Registra el pedido para poder imputarle albaranes hasta cubrir su importe.', side: 'top', align: 'end' },
        },
    ],
    'pedidos-clientes-edit': [
        {
            element: '#numero_pedido',
            popover: { title: '1. Cabecera del pedido', description: 'Actualiza número de pedido, referencia manual, fecha o CC.', side: 'bottom', align: 'start' },
        },
        {
            element: '#line_descripcion',
            popover: { title: '2. Líneas del pedido', description: 'Añade, edita o elimina líneas económicas; la tabla recalculará el importe total en tiempo real.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '3. Guardar cambios', description: 'Actualiza el pedido y recalcula automáticamente lo pendiente de facturar.', side: 'top', align: 'end' },
        },
    ],
    'pedidos-clientes-albaranes': [
        {
            element: '.pedidos-clientes-header__actions',
            popover: { title: '1. Acciones de cabecera', description: 'Desde aquí puedes imputar un nuevo albarán a este pedido (si queda saldo) o volver al listado.', side: 'bottom', align: 'end' },
        },
        {
            element: '.albaran-info-header',
            popover: { title: '2. Resumen del pedido', description: 'Muestra cliente, nº de pedido, importe total, importe consumido y saldo pendiente.', side: 'bottom', align: 'start' },
        },
        {
            element: '.pedidos-clientes-table',
            popover: { title: '3. Líneas y Albaranes vinculados', description: 'Consulta el consumo línea a línea (Cantidad/Importe inicial, consumido y pendiente) y la tabla de albaranes imputados; pulsa el botón de desglose para abrir la ventana correspondiente (incluye su propia guía ?).', side: 'top', align: 'start' },
        },
    ],
    'pedidos-show-cliente': [
        {
            element: '.pedido-cliente-card',
            popover: { title: '1. Ficha de líneas del pedido', description: 'Muestra cada artículo, descripción, cantidad, precio unitario, total y botones de acción.', side: 'top', align: 'start' },
        },
        {
            element: 'table tbody tr:first-child button[data-target="#modalEditarDescripcion"]',
            popover: { title: '2. Editar descripción', description: 'Este botón abre la ventana correspondiente para corregir el texto de la línea sin alterar precios ni cantidades.', side: 'left', align: 'start' },
        },
    ],
    'bolsas-index': [
        {
            element: '.bolsa-hero-actions',
            popover: { title: '1. Nueva Bolsa y acceso a Albaranes', description: 'Crea una nueva Bolsa Global con tope económico o salta directamente al listado de albaranes.', side: 'bottom', align: 'end' },
        },
        {
            element: '.crm-search-form',
            popover: { title: '2. Buscador de bolsas', description: 'Localiza bolsas por cliente, número, presupuesto origen o tipo de bolsa.', side: 'bottom', align: 'start' },
        },
        {
            element: '.bolsa-grid, table',
            popover: { title: '3. Tarjetas / Roscos de Bolsa', description: 'Cada tarjeta muestra el rosco de consumo (Pendiente, Comprometido, Facturado y Disponible) junto con los botones de Ver detalle, Imputar albarán y Editar.', side: 'top', align: 'start' },
        },
    ],
    'bolsas-create': [
        {
            element: '#id_cliente',
            popover: { title: '1. Cliente titular', description: 'Elige el cliente al que pertenece la bolsa económica.', side: 'bottom', align: 'start' },
        },
        {
            element: '#presupuesto_id',
            popover: { title: '2. Presupuesto asociado', description: 'Vincula el presupuesto de referencia del que nace esta bolsa.', side: 'bottom', align: 'start' },
        },
        {
            element: '#numero',
            popover: { title: '3. Nº Bolsa, Tipo y Fecha', description: 'Define el número identificador, tipo de bolsa y fecha.', side: 'bottom', align: 'start' },
        },
        {
            element: '#total',
            popover: { title: '4. Tope económico (€)', description: 'Define el fondo máximo disponible para ir consumiendo mediante albaranes.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Crear Bolsa', description: 'Guarda la bolsa y déjala lista para recibir imputaciones.', side: 'top', align: 'end' },
        },
    ],
    'bolsas-edit': [
        {
            element: '#id_cliente',
            popover: { title: '1. Cliente y presupuesto', description: 'Revisa o actualiza el cliente titular, presupuesto vinculado, número o tipo de bolsa.', side: 'bottom', align: 'start' },
        },
        {
            element: '#total',
            popover: { title: '2. Tope económico (€)', description: 'Puedes ampliar o ajustar el tope siempre que sea igual o superior al importe ya imputado.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '3. Guardar cambios', description: 'Recalcula automáticamente el saldo disponible de la bolsa.', side: 'top', align: 'end' },
        },
    ],
    'bolsas-show': [
        {
            element: '.bolsa-hero-actions',
            popover: { title: '1. Acciones de la bolsa', description: 'Imputa directamente un nuevo albarán a esta bolsa, edita su tope o elimina la bolsa si no tiene consumos.', side: 'bottom', align: 'end' },
        },
        {
            element: '.crm-kpis-grid-5',
            popover: { title: '2. 5 Tarjetas de desglose económico', description: 'Consulta de un vistazo Tope, Pendiente, Comprometido, Facturado y Saldo Disponible real.', side: 'bottom', align: 'start' },
        },
        {
            element: '.bolsa-detail-grid',
            popover: { title: '3. Rosco visual', description: 'Gráfico porcentual del consumo de la bolsa según el estado de sus albaranes.', side: 'top', align: 'start' },
        },
        {
            element: 'table thead',
            popover: { title: '4. Tabla de albaranes imputados', description: 'Columnas: Fecha, Nº Albarán, CC, Total Albarán, Imputado a Bolsa, Estado, PDF y Acciones (desvincular o ver detalle).', side: 'top', align: 'start' },
        },
    ],
    'albaranes-index': [
        {
            element: '.albaranes-toolbar-actions',
            popover: { title: '1. Acciones superiores', description: 'Accede a Bolsas de Clientes, ajusta el Correlativo o crea un Nuevo Albarán.', side: 'bottom', align: 'end' },
        },
        {
            element: '.crm-kpis-grid',
            popover: { title: '2. Tarjetas de resumen', description: 'Muestra el total de albaranes, importe acumulado, facturados y pendientes en la sede activa.', side: 'bottom', align: 'start' },
        },
        {
            element: '.albaranes-filter-bar',
            popover: { title: '3. Buscador y filtros', description: 'Filtra por número, cliente, CC, descripción, rango de fechas o estado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.albaranes-table-card table thead',
            popover: { title: '4. Columnas de la tabla', description: 'Nº Albarán, Fecha, Cliente, CC, Importe Total, Estado, Bolsas / Pedidos Imputados y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.albaranes-table-card table tbody tr:first-child .presupuesto-action-group',
            popover: { title: '5. Botones de fila', description: 'Ver ficha detalle, Editar datos/reparto, Previsualizar PDF, Cambiar estado (Pendiente/Comprometido/Facturado) o Eliminar.', side: 'left', align: 'end' },
        },
    ],
    'albaranes-edit': [
        {
            element: '#numero',
            popover: { title: '1. Cabecera del albarán', description: 'Modifica fecha, estado, CC o título.', side: 'bottom', align: 'start' },
        },
        {
            element: '#albaran_importe_total',
            popover: { title: '2. Importe Total (€)', description: 'Se recalcula automáticamente al editar las líneas a facturar, o puedes ajustarlo si no hay líneas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-add-imputacion-row',
            popover: { title: '3. Reajustar bolsas o pedidos', description: 'Añade filas de bolsa o pedido, trae sus líneas o ajusta los importes de las existentes.', side: 'left', align: 'start' },
        },
        {
            element: '#albaran-lineas-panel',
            popover: { title: '4. Líneas a Facturar', description: 'Edita nombre, medida, unidades, precio unitario, margen (%) y total de cada concepto.', side: 'top', align: 'start' },
        },
        {
            element: '#imputaciones-status-box',
            popover: { title: '5. Cuadre y guardado', description: 'Cuando el pendiente de asignar marque 0,00 €, pulsa el botón para actualizar saldos y PDF.', side: 'top', align: 'start' },
        },
    ],
    'albaranes-show': [
        {
            element: '.albaran-hero-actions',
            popover: { title: '1. Barra de acciones', description: 'Vuelve al listado, abre el visor PDF, cambia el estado, edita el reparto o elimina el albarán.', side: 'bottom', align: 'end' },
        },
        {
            element: '.detail-stat-box',
            popover: { title: '2. Tarjeta de importe y datos', description: 'Resume cliente, fecha, Centro de Coste, estado actual e importe total certificado.', side: 'right', align: 'start' },
        },
        {
            element: '.albaran-panel--table',
            popover: { title: '3. Tablas de imputación (Bolsas y Pedidos)', description: 'Muestra cada bolsa y/o pedido destino, presupuesto origen, importe cargado, saldo restante y botón para ver detalle.', side: 'top', align: 'start' },
        },
    ],
    'albaranes-correlativo': [
        {
            element: '.corr-stats',
            popover: { title: '1. Tarjetas de estado actual', description: 'Formato actual, máximo usado, documentos generados con este formato y ajuste manual de administrador activo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#formato',
            popover: { title: '2. Formato de numeración', description: 'Define prefijo, año y ceros del contador (ej. A0000-26) para los nuevos albaranes.', side: 'bottom', align: 'start' },
        },
        {
            element: '#next',
            popover: { title: '3. Siguiente número y vista previa', description: 'Ajusta el contador y verifica el ejemplo resultante en esta pantalla antes de guardar.', side: 'bottom', align: 'start' },
        },
    ],
    'modal-pedido-doc': [
        {
            element: '#pedidoDocModalOpen',
            popover: { title: '1. Abrir en pestaña nueva', description: 'Abre el documento PDF del pedido en una pestaña independiente para descargarlo o imprimirlo a pantalla completa.', side: 'bottom', align: 'end' },
        },
        {
            element: '#pedidoDocModal .modal-body',
            popover: { title: '2. Visor integrado', description: 'Previsualización directa del documento adjunto sin salir del listado de pedidos.', side: 'top', align: 'center' },
        },
    ],
    'modal-pedido-desglose': [
        {
            element: '#modalDesgloseDescripcion',
            popover: { title: '1. Partida seleccionada', description: 'Muestra la descripción exacta de la línea del pedido cuyo consumo estás auditando.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalDesgloseBody',
            popover: { title: '2. Tabla de albaranes imputados', description: 'Detalla en qué albaranes, en qué fechas y con qué cantidad e importe se ha consumido esta partida.', side: 'top', align: 'start' },
        },
    ],
    'modal-pedido-editar-desc': [
        {
            element: '#edit_descripcion',
            popover: { title: '1. Nueva descripción de línea', description: 'Modifica el texto descriptivo de la partida. Es obligatorio y no altera precios ni cantidades.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalEditarDescripcion button[type="submit"]',
            popover: { title: '2. Guardar descripción', description: 'Aplica el cambio inmediatamente sobre la línea del pedido.', side: 'top', align: 'end' },
        },
    ],
    'inventario-create-item': [
        {
            element: '.inventory-item-form',
            popover: { title: '1. Datos del artículo maestro', description: 'Completa código SKU, nombre, descripción, proveedor y stock mínimo de seguridad.', side: 'top', align: 'start' },
        },
        {
            element: 'select[name="clase_id"], #clase_id',
            popover: { title: '2. Clase y ventana rápida (+)', description: 'Asigna una categoría existente o pulsa el botón + para crear una nueva al instante (incluye su propia guía ?).', side: 'bottom', align: 'start' },
        },
        {
            element: 'select[name="almacen_id"], #almacen_id',
            popover: { title: '3. Almacén inicial y ventana rápida (+)', description: 'Elige el almacén donde se ubicará o crea uno al vuelo con esta opción (incluye su propia guía ?).', side: 'bottom', align: 'start' },
        },
        {
            element: '#has-variants-toggle',
            popover: { title: '4. Interruptor de variantes', description: 'Actívalo si el producto tiene tallas, colores o modelos con código SKU y stock independiente; si no, define aquí el stock simple.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar artículo', description: 'Registra el producto (y todas sus variantes generadas) en el catálogo de la sede activa.', side: 'top', align: 'end' },
        },
    ],
    'inventario-edit': [
        {
            element: '.inventory-item-form',
            popover: { title: '1. Datos generales y proveedor', description: 'Actualiza código, nombre, descripción, proveedor o stock mínimo del producto.', side: 'top', align: 'start' },
        },
        {
            element: 'select[name="clase_id"], #clase_id',
            popover: { title: '2. Clase y Almacén (con ventanas rápidas)', description: 'Reasigna clase o almacén, o crea nuevos al instante mediante sus botones +.', side: 'bottom', align: 'start' },
        },
        {
            element: '#has-variants-toggle',
            popover: { title: '3. Variantes vs Stock simple', description: 'Activa variantes si tiene tallas o modelos, o gestiona directamente el stock simple del artículo.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '4. Guardar cambios', description: 'Aplica las modificaciones manteniendo íntegro el historial de movimientos en el historial.', side: 'top', align: 'end' },
        },
    ],
    'inventario-entrada': [
        {
            element: '#almacen_destino_id',
            popover: { title: '1. Almacén de destino', description: 'Selecciona el almacén donde ingresarán las unidades.', side: 'bottom', align: 'start' },
        },
        {
            element: '#documento_referencia',
            popover: { title: '2. Documento o Albarán de referencia', description: 'Introduce el nº de albarán del proveedor o referencia de compra.', side: 'bottom', align: 'start' },
        },
        {
            element: '#observaciones',
            popover: { title: '3. Observaciones', description: 'Notas adicionales sobre la recepción de mercancía.', side: 'bottom', align: 'start' },
        },
        {
            element: '#select_variante_picker',
            popover: { title: '4. Selector de artículo / variante', description: 'Busca y elige el producto o talla exacta que vas a dar de entrada.', side: 'top', align: 'start' },
        },
        {
            element: '#input_cantidad_picker',
            popover: { title: '5. Cantidad y Botón Añadir', description: 'Indica las unidades y pulsa el botón para añadir la línea a la tabla.', side: 'top', align: 'start' },
        },
        {
            element: '.kardex-table-wrap thead',
            popover: { title: '6. Tabla de líneas a ingresar', description: 'Columnas: SKU / Código, Descripción de la Variante, Uds. a ingresar y Acción (quitar fila).', side: 'top', align: 'start' },
        },
        {
            element: '#summary-items',
            popover: { title: '7. Resumen de referencias y unidades', description: 'Verifica cuántas referencias y unidades totales vas a sumar.', side: 'left', align: 'start' },
        },
        {
            element: '#btn-submit',
            popover: { title: '8. Confirmar entrada en el historial', description: 'Suma el stock al almacén seleccionado y registra el movimiento.', side: 'left', align: 'end' },
        },
    ],
    'inventario-salida': [
        {
            element: '#almacen_origen_id',
            popover: { title: '1. Almacén de origen', description: 'Selecciona el almacén del que se descontarán las existencias.', side: 'bottom', align: 'start' },
        },
        {
            element: '#personal_id',
            popover: { title: '2. Trabajador receptor y Tallas', description: 'Al elegir trabajador, el sistema muestra automáticamente sus tallas registradas para evitar errores al entregar EPIs.', side: 'bottom', align: 'start' },
        },
        {
            element: '#ot',
            popover: { title: '3. OT, Referencia y Notas', description: 'Indica opcionalmente la OT de destino, albarán interno y observaciones.', side: 'bottom', align: 'start' },
        },
        {
            element: '#select-producto-picker',
            popover: { title: '4. Selector de artículo / variante', description: 'Busca el material o EPI en esta pantalla.', side: 'top', align: 'start' },
        },
        {
            element: '#input-cantidad-picker',
            popover: { title: '5. Cantidad y Botón Añadir', description: 'Indica unidades y pulsa el botón Añadir.', side: 'top', align: 'start' },
        },
        {
            element: '#tabla-lineas thead',
            popover: { title: '6. Tabla de líneas de salida', description: 'Columnas: SKU / Código, Artículo / Variante, Stock Disp., Cantidad a descontar y Acción.', side: 'top', align: 'start' },
        },
        {
            element: '.kardex-summary-card',
            popover: { title: '7. Resumen y Aviso EPI', description: 'Comprueba los totales; si entregas EPIs vinculados a un trabajador se generará automáticamente su acta/documento.', side: 'left', align: 'start' },
        },
        {
            element: '#btn-submit-form',
            popover: { title: '8. Confirmar salida de stock', description: 'Descuenta las unidades del almacén y registra el movimiento en el historial.', side: 'left', align: 'end' },
        },
    ],
    'inventario-traslado': [
        {
            element: '#almacen_origen_id',
            popover: { title: '1. Almacén Origen', description: 'Elige el almacén desde el cual sale el material.', side: 'bottom', align: 'start' },
        },
        {
            element: '#almacen_destino_id',
            popover: { title: '2. Almacén Destino', description: 'Elige el almacén que recibirá el material dentro de la misma sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '#documento_referencia',
            popover: { title: '3. Referencia y Notas', description: 'Documenta el motivo o referencia interna del movimiento.', side: 'bottom', align: 'start' },
        },
        {
            element: '#picker_producto_origen',
            popover: { title: '4. Selector de producto en origen', description: 'Muestra únicamente las referencias con stock disponible en el almacén origen.', side: 'top', align: 'start' },
        },
        {
            element: '#picker_cantidad_origen',
            popover: { title: '5. Cantidad y Botón Añadir', description: 'Indica unidades y pulsa el botón Añadir.', side: 'top', align: 'start' },
        },
        {
            element: '.kardex-table-wrap thead',
            popover: { title: '6. Tabla de traslado', description: 'Columnas: SKU / Código, Descripción, Almacén Origen, Stock Disp., Uds. a Mover y Acción.', side: 'top', align: 'start' },
        },
        {
            element: '.transfer-route-box',
            popover: { title: '7. Ruta visual y Totales', description: 'Confirma el almacén de origen, el almacén de destino y el total de referencias y unidades a trasladar.', side: 'left', align: 'start' },
        },
        {
            element: '#btn_submit_transfer',
            popover: { title: '8. Confirmar traslado', description: 'Ejecuta el traspaso entre almacenes manteniendo intacto el stock global de la sede.', side: 'left', align: 'end' },
        },
    ],
    'inventario-show': [
        {
            element: '.inventory-item-form',
            popover: { title: '1. Ficha técnica completa', description: 'Consulta en solo lectura descripción, código SKU, clase, proveedor, stock mínimo y desglose por variante y almacén.', side: 'top', align: 'start' },
        },
        {
            element: '.btn-erp-back',
            popover: { title: '2. Volver al Inventario', description: 'Regresa al catálogo general para realizar movimientos de entrada, salida o edición.', side: 'left', align: 'start' },
        },
    ],
    'inventario-acciones-index': [
        {
            element: '.actions-tabs',
            popover: { title: '1. Pestañas de tipo de movimiento', description: 'Alterna entre Salidas, Entradas, Traslados y Historial de movimientos del almacén.', side: 'bottom', align: 'start' },
        },
        {
            element: '.actions-filter-card',
            popover: { title: '2. Filtros y botón Filtrar', description: 'Filtra por receptor/solicitante, documento/albarán, OT, almacén o rango de fechas.', side: 'bottom', align: 'start' },
        },
        {
            element: '.actions-stats',
            popover: { title: '3. Resumen estadístico', description: 'Muestra el conteo de movimientos encontrados con los criterios actuales.', side: 'bottom', align: 'start' },
        },
        {
            element: '.actions-container table thead',
            popover: { title: '4. Columnas de la tabla', description: 'Tipo, Fecha, Receptor / Solicitante, Albarán / Ref. o Proyecto/OT, Almacén actual, Estado y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.actions-container table tbody tr:first-child .row-actions',
            popover: { title: '5. Botones de fila', description: 'Ver detalle completo del movimiento, descargar el acta PDF de entrega o anular/cancelar registro.', side: 'left', align: 'end' },
        },
    ],
    'inventario-acciones-show': [
        {
            element: '.actions-stats',
            popover: { title: '1. Tarjetas de cabecera del movimiento', description: 'Muestra tipo de operación, fecha exacta, almacén, solicitante y código de registro.', side: 'bottom', align: 'start' },
        },
        {
            element: '.actions-content table thead',
            popover: { title: '2. Columnas de líneas movidas', description: 'Ítem, Código, Descripción, Almacén origen, Almacén actual y Cantidad movida.', side: 'top', align: 'start' },
        },
    ],
    'inventario-informes-index': [
        {
            element: '.actions-tabs',
            popover: { title: '1. Pestañas de tipo de informe', description: 'Elige entre informes de Salidas, Entradas, Traslados o Stock actual.', side: 'bottom', align: 'start' },
        },
        {
            element: '.actions-filter-card',
            popover: { title: '2. Filtros del informe y botón Filtrar', description: 'Acota por fechas, almacén, clase o trabajador antes de previsualizar o exportar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.btn-erp-csv',
            popover: { title: '3. Botón Exportar CSV', description: 'Descarga el informe exacto en formato CSV y lo guarda en el historial inferior.', side: 'bottom', align: 'end' },
        },
        {
            element: '.actions-content table thead',
            popover: { title: '4. Vista previa de datos', description: 'Tabla previa con columnas detalladas (SKU, talla, cantidad, almacén, solicitante/proveedor y fecha).', side: 'top', align: 'start' },
        },
        {
            element: '.history-section',
            popover: { title: '5. Historial de exportaciones (con ventana)', description: 'Lista los informes generados anteriormente; pulsa el ojo para abrir la ventana correspondiente (incluye su propia guía ?) o descárgalos.', side: 'top', align: 'start' },
        },
    ],
    'almacenes-index': [
        {
            element: '#btnOpenCrearAlmacen',
            popover: { title: '1. Botón Nuevo Almacén', description: 'Abre la ventana correspondiente (incluye su propia guía ?) para dar de alta una ubicación logística sin salir de la pantalla.', side: 'left', align: 'start' },
        },
        {
            element: '.erp-table thead',
            popover: { title: '2. Columnas de la tabla', description: 'Nombre / Código, Descripción, Referencias con Stock, Unidades Totales, Estado (Activo/Inactivo) y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.erp-table tbody tr:first-child',
            popover: { title: '3. Botones de fila y ventana de edición', description: 'Pulsa Editar para abrir la ventana correspondiente (incluye su propia guía ?) o elimina el almacén si no tiene existencias.', side: 'top', align: 'start' },
        },
    ],
    'almacenes-create': [
        {
            element: '#nombre_almacen',
            popover: { title: '1. Nombre del almacén', description: 'Introduce un nombre identificativo (ej. Almacén Central, Furgón 02, Obra Norte).', side: 'bottom', align: 'start' },
        },
        {
            element: '#descripcion_almacen',
            popover: { title: '2. Descripción', description: 'Detalla la ubicación física o uso asignado al almacén.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '3. Guardar almacén', description: 'Crea el almacén y lo habilita en el inventario de la sede.', side: 'top', align: 'end' },
        },
    ],
    'almacenes-edit': [
        {
            element: '#nombre_almacen',
            popover: { title: '1. Nombre del almacén', description: 'Actualiza el nombre identificativo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#descripcion_almacen',
            popover: { title: '2. Descripción', description: 'Actualiza la descripción o ubicación física.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '3. Guardar cambios', description: 'Guarda los cambios sin alterar las existencias almacenadas.', side: 'top', align: 'end' },
        },
    ],
    'clases-index': [
        {
            element: '#btnOpenCrearClase',
            popover: { title: '1. Botón Nueva Clase', description: 'Abre la ventana correspondiente (incluye su propia guía ?) para añadir una categoría de inventario.', side: 'left', align: 'start' },
        },
        {
            element: '.erp-table thead',
            popover: { title: '2. Columnas de la tabla', description: 'Muestra Nombre de Clase, Ítems Asociados, Fecha de Creación y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.erp-table tbody tr:first-child',
            popover: { title: '3. Botones de fila y ventana de edición', description: 'Pulsa Editar para abrir la ventana correspondiente (incluye su propia guía ?) o Elimina la clase si no tiene artículos asociados.', side: 'top', align: 'start' },
        },
    ],
    'clases-create': [
        {
            element: '#nombre',
            popover: { title: '1. Nombre de la clase', description: 'Introduce la categoría (ej. EPI, Herramientas, Consumibles).', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '2. Guardar clase', description: 'Registra la clase para poder asignarla al crear o editar productos.', side: 'top', align: 'end' },
        },
    ],
    'clases-edit': [
        {
            element: '#nombre',
            popover: { title: '1. Nombre de la clase', description: 'Modifica el nombre de la categoría de inventario.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '2. Guardar cambios', description: 'Actualiza el nombre en todos los artículos vinculados.', side: 'top', align: 'end' },
        },
    ],
    'modal-inv-variantes': [
        {
            element: '#btnEditarPadreModal',
            popover: { title: '1. Editar matriz o Nueva variante', description: 'Usa Editar matriz para modificar el producto principal o Nueva variante para añadir otra talla o modelo.', side: 'bottom', align: 'end' },
        },
        {
            element: '#inputBuscarVarianteModal',
            popover: { title: '2. Buscador y contadores de estado', description: 'Filtra variantes por código o atributo, alterna entre Todos/Óptimo/Bajo/Crítico o marca la casilla de alertas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#tbodyVariantesModal',
            popover: { title: '3. Tabla de variantes', description: 'Muestra SKU, Atributos, Stock por almacén, Stock Total, Estado y acciones rápidas por variante.', side: 'top', align: 'start' },
        },
    ],
    'modal-inv-clase-quick': [
        {
            element: '#quickInputNombreClase',
            popover: { title: '1. Nombre de la clase rápida', description: 'Escribe el nombre de la nueva categoría sin perder los datos que ya rellenaste en el formulario del producto.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btnSaveQuickClase',
            popover: { title: '2. Guardar y seleccionar', description: 'Crea la clase al instante y la deja seleccionada automáticamente en el formulario.', side: 'top', align: 'end' },
        },
    ],
    'modal-inv-almacen-quick': [
        {
            element: '#quickInputNombreAlmacen',
            popover: { title: '1. Nombre y código del almacén', description: 'Indica el nombre y código corto de la nueva ubicación.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btnSaveQuickAlmacen',
            popover: { title: '2. Guardar almacén rápido', description: 'Crea el almacén y lo deja disponible inmediatamente para asignar stock.', side: 'top', align: 'end' },
        },
    ],
    'modal-inv-informe-hist': [
        {
            element: '#modalHistTitle',
            popover: { title: '1. Título del informe histórico', description: 'Indica el tipo de informe y parámetros con los que se generó la exportación.', side: 'bottom', align: 'start' },
        },
        {
            element: '#tablaPreviewModalHist',
            popover: { title: '2. Tabla previsualizada', description: 'Muestra las filas exactas registradas en ese informe CSV histórico.', side: 'top', align: 'start' },
        },
    ],
    'modal-almacen-crear': [
        {
            element: '#crear-almacen-nombre',
            popover: { title: '1. Nombre y código', description: 'Introduce el nombre obligatorio y un código corto opcional para identificar el almacén.', side: 'bottom', align: 'start' },
        },
        {
            element: '#crear-almacen-descripcion',
            popover: { title: '2. Descripción y estado activo', description: 'Detalla la ubicación y marca la casilla si estará operativo de inmediato.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalCrearAlmacen button[type="submit"]',
            popover: { title: '3. Crear almacén', description: 'Guarda el almacén y recarga la tabla.', side: 'top', align: 'end' },
        },
    ],
    'modal-almacen-editar': [
        {
            element: '#editar-almacen-nombre',
            popover: { title: '1. Nombre, código y descripción', description: 'Actualiza el nombre, código, descripción y la casilla de almacén activo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalEditarAlmacen button[type="submit"]',
            popover: { title: '2. Guardar cambios', description: 'Actualiza los datos del almacén seleccionado.', side: 'top', align: 'end' },
        },
    ],
    'modal-clase-crear': [
        {
            element: '#crear-clase-nombre',
            popover: { title: '1. Nombre de la clase', description: 'Escribe el nombre de la nueva categoría (ej. EPI, Herramientas, Consumibles).', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalCrearClase button[type="submit"]',
            popover: { title: '2. Crear clase', description: 'Guarda la categoría en el catálogo de inventario.', side: 'top', align: 'end' },
        },
    ],
    'modal-clase-editar': [
        {
            element: '#editar-clase-nombre',
            popover: { title: '1. Nuevo nombre de la clase', description: 'Modifica el nombre de la categoría seleccionada.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalEditarClase button[type="submit"]',
            popover: { title: '2. Guardar cambios', description: 'Actualiza el nombre en todos los productos asociados.', side: 'top', align: 'end' },
        },
    ],
    'personal-index': [
        {
            element: '.personal-hero-actions a[href*="cursos"]',
            popover: { title: '1. Catálogo de Cursos', description: 'Accede directamente al módulo formativo para asignar cursos o revisar caducidades de la plantilla.', side: 'bottom', align: 'start' },
        },
        {
            element: '.personal-hero-actions a[href*="puestos-trabajo"]',
            popover: { title: '2. Gestionar Puestos', description: 'Define los puestos de trabajo y la periodicidad en meses de su reconocimiento médico.', side: 'bottom', align: 'start' },
        },
        {
            element: '.personal-hero-actions a[href*="tallas"]',
            popover: { title: '3. Gestionar Tallas', description: 'Abre el resumen global de tallas de ropa y EPIs, con filtros de tallas pendientes y exportación PDF/CSV.', side: 'bottom', align: 'start' },
        },
        {
            element: '.personal-hero-actions a[href*="create"]',
            popover: { title: '4. Nuevo Trabajador', description: 'Abre el formulario completo de alta de personal en la sede activa.', side: 'bottom', align: 'end' },
        },
        {
            element: '#alerta_dias',
            popover: { title: '5. Filtro por días de caducidad', description: 'Filtra trabajadores con cursos o revisiones que caducan en los próximos X días o ya caducados.', side: 'bottom', align: 'start' },
        },
        {
            element: '#alerta_nombre',
            popover: { title: '6. Filtro por curso / alerta', description: 'Acota el listado a un curso concreto para ver qué trabajadores lo tienen en aviso o caducado.', side: 'bottom', align: 'start' },
        },
        {
            element: '#q',
            popover: { title: '7. Buscador por nombre o DNI', description: 'Escribe nombre, apellidos, DNI o ID RRHH para localizar rápidamente a un trabajador.', side: 'bottom', align: 'start' },
        },
        {
            element: '#personal-table-container table thead',
            popover: { title: '8. Columnas de la tabla', description: 'Casilla de selección masiva, Trabajador (nombre, ID RRHH y estado), Departamento/Puesto, Estado de Cursos PRL, Tallas y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '#personal-table-container table tbody tr:first-child',
            popover: { title: '9. Acciones por trabajador', description: 'Al marcar la casilla izquierda aparece la barra inferior para asignar curso, cambiar departamento o exportar en lote. En la fila puedes entrar a la ficha completa o editar.', side: 'top', align: 'start' },
        },
    ],
    'personal-show': [
        {
            element: '.profile-hero-actions a[href*="salida"]',
            popover: { title: '1. Registrar Salida de EPI / Material', description: 'Abre el formulario de salida de inventario con este trabajador ya preseleccionado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.profile-hero-actions a[href*="edit"]',
            popover: { title: '2. Editar Perfil', description: 'Modifica datos personales, sedes asignadas, puesto, fechas médicas y tallas.', side: 'bottom', align: 'start' },
        },
        {
            element: '.profile-hero-actions button[type="submit"]',
            popover: { title: '3. Dar de Baja / Alta', description: 'Cambia el estado del trabajador entre Activo e Inactivo sin borrar su historial.', side: 'bottom', align: 'start' },
        },
        {
            element: '#open-delete-personal',
            popover: { title: '4. Eliminar trabajador', description: 'Abre la confirmación para eliminar la ficha (si no tiene bloqueos de historial).', side: 'bottom', align: 'end' },
        },
        {
            element: '.profile-card--main-sidebar',
            popover: { title: '5. Tarjeta resumen lateral', description: 'Muestra nombre, estado activo/inactivo, DNI, ID RRHH, departamento, puesto y sedes vinculadas.', side: 'right', align: 'start' },
        },
        {
            element: '.profile-tabs-nav',
            popover: { title: '6. Navegación por las 4 pestañas', description: 'La ficha se divide en 4 apartados: Información Corporativa, Tallas/EPIs/PRL, Formación/Cursos e Inventario/Equipos. Vamos a recorrer los 4.', side: 'bottom', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-corporativo"]',
            element: '#tab-corporativo .profile-card:first-child',
            popover: { title: '7. Pestaña 1: Información Corporativa y Médica', description: 'Muestra teléfono, correo, centro de reconocimiento médico, última/próxima revisión médica y fechas de graduación.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-corporativo"]',
            element: '#tab-corporativo .profile-card:last-child',
            popover: { title: '8. Pestaña 1: Observaciones', description: 'Notas internas, restricciones médicas o comentarios relevantes del trabajador.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-epis"]',
            element: '#tab-epis .profile-card:first-child',
            popover: { title: '9. Pestaña 2: Tallas y EPIs', description: 'Resumen visual de las tallas registradas del trabajador (camiseta, pantalón, calzado, guantes, casco...).', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-epis"]',
            element: '.prl-upload-form[data-tipo="riesgos"]',
            popover: { title: '10. Pestaña 2: Documento Información de Riesgos', description: 'Selecciona y sube el PDF o imagen firmada de información de riesgos laborales del puesto.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-epis"]',
            element: '.prl-upload-form[data-tipo="epi"]',
            popover: { title: '11. Pestaña 2: Documento de EPIs del Puesto', description: 'Adjunta el justificante firmado de entrega de EPIs obligatorios del puesto.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-epis"]',
            element: '#toggle-history-filter',
            popover: { title: '12. Pestaña 2: Registro Histórico de Documentos', description: 'Usa este interruptor para ver solo documentos vigentes o todo el historial, con enlace de descarga en cada fila de la tabla.', side: 'top', align: 'end' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-formacion"]',
            element: '#tab-formacion .profile-card:first-child',
            popover: { title: '13. Pestaña 3: Asignar nuevo curso', description: 'Selecciona un curso, fecha de realización, aptitud y observaciones para añadirlo al expediente del trabajador.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-formacion"]',
            element: '#tab-formacion .profile-card:last-child',
            popover: { title: '14. Pestaña 3: Tabla de Formación y Cursos', description: 'Lista todos los cursos realizados, fecha de realización, caducidad, estado (apto/aviso/caducado) y acciones.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-inventario"]',
            element: '#tab-inventario .profile-card:first-child',
            popover: { title: '15. Pestaña 4: Equipos y Herramientas a su cargo', description: 'Muestra los equipos informáticos, aparatos o herramientas de planta asignados actualmente al trabajador.', side: 'top', align: 'start' },
        },
        {
            tabClick: '.profile-tab-btn[data-target="tab-inventario"]',
            element: '#tab-inventario .profile-card:last-child',
            popover: { title: '16. Pestaña 4: Histórico de Salidas de Inventario', description: 'Tabla con todas las entregas de material y EPIs desde almacén (fecha, nº salida, artículos y documento).', side: 'top', align: 'start' },
        },
    ],
    'personal-edit': [
        {
            element: '#name',
            popover: { title: '1. Nombre y Apellidos', description: 'Nombre completo del trabajador tal como aparecerá en listados, actas y diplomas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#dni_nie',
            popover: { title: '2. DNI / NIE y ID RRHH', description: 'Documentos identificativos únicos para búsquedas y vinculación con documentos RRHH.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-manage-deptos',
            popover: { title: '3. Departamentos', description: 'Asigna uno o varios departamentos; con este botón puedes crear o gestionar nuevos departamentos al instante.', side: 'bottom', align: 'start' },
        },
        {
            element: '#proyecto_ids',
            popover: { title: '4. Sedes / Proyectos', description: 'Selecciona en qué sedes trabaja esta persona. Solo aparecerá en los listados de las sedes marcadas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#puesto_trabajo_id',
            popover: { title: '5. Puesto de Trabajo', description: 'Define su puesto y la periodicidad automática de su reconocimiento médico.', side: 'bottom', align: 'start' },
        },
        {
            element: '#ultima_revision_medica',
            popover: { title: '6. Revisión médica y Graduación', description: 'Introduce las fechas médicas y de graduación; usa los botones "Poner hoy" para autocompletar con la fecha actual.', side: 'top', align: 'start' },
        },
        {
            element: '#sin_tallas',
            popover: { title: '7. Tallas y Equipamiento', description: 'Selecciona la talla de cada prenda/EPI (camiseta, chaqueta, calzado, casco...) o marca "Sin tallas" si no requiere equipamiento.', side: 'top', align: 'start' },
        },
        {
            element: '#descripcion',
            popover: { title: '8. Observaciones', description: 'Notas internas sobre el trabajador, restricciones médicas o particularidades.', side: 'top', align: 'start' },
        },
        {
            element: 'button[form="personal-edit-form"]',
            popover: { title: '9. Guardar Cambios', description: 'Guarda todos los datos y devuelve a la ficha del trabajador.', side: 'bottom', align: 'end' },
        },
    ],
    'personal-puestos': [
        {
            element: 'input[name="nombre"]',
            popover: { title: '1. Nombre del puesto', description: 'Escribe el nombre del puesto (ej. SOLDADOR/A, ADMINISTRATIVO/A).', side: 'bottom', align: 'start' },
        },
        {
            element: 'input[name="periodicidad_meses"]',
            popover: { title: '2. Periodicidad médica (meses)', description: 'Indica cada cuántos meses toca reconocimiento médico (ej. 12). Se usa para calcular la próxima revisión en Personal.', side: 'bottom', align: 'start' },
        },
        {
            element: '.pt-create-container button[type="submit"]',
            popover: { title: '3. Crear puesto', description: 'Añade el puesto al catálogo de la sede.', side: 'bottom', align: 'end' },
        },
        {
            element: '.pt-table thead',
            popover: { title: '4. Columnas de la tabla', description: 'Muestra Nombre del puesto, Periodicidad médica asignada, Trabajadores vinculados y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.pt-table tbody tr:first-child',
            popover: { title: '5. Botones de fila', description: 'Edita el nombre/meses en el ventana o elimina el puesto si no tiene trabajadores asociados.', side: 'top', align: 'start' },
        },
    ],
    'personal-tallas': [
        {
            element: '#estado',
            popover: { title: '1. Filtro por prenda / estado', description: 'Filtra trabajadores por una prenda o situación concreta.', side: 'bottom', align: 'start' },
        },
        {
            element: '#departamento',
            popover: { title: '2. Filtro por departamento', description: 'Acota el informe de tallas a un departamento específico.', side: 'bottom', align: 'start' },
        },
        {
            element: '#q',
            popover: { title: '3. Buscar trabajador', description: 'Localiza un trabajador concreto por nombre o apellidos.', side: 'bottom', align: 'start' },
        },
        {
            element: '#incluir_inactivos',
            popover: { title: '4. Incluir inactivos', description: 'Marca esta casilla si quieres ver también a trabajadores dados de baja.', side: 'bottom', align: 'start' },
        },
        {
            element: '.js-filter-missing',
            popover: { title: '5. Tarjetas de tallas pendientes', description: 'Haz clic en cualquier tarjeta roja para filtrar al instante qué trabajadores tienen esa talla sin rellenar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.js-filter-size',
            popover: { title: '6. Tarjetas de recuento por talla', description: 'Muestran cuántas unidades de cada talla necesita la plantilla; al pulsarlas filtran la tabla.', side: 'bottom', align: 'start' },
        },
        {
            element: 'table thead',
            popover: { title: '7. Columnas de la tabla', description: 'Muestra Trabajador, Departamento y la talla registrada en cada prenda/EPI.', side: 'top', align: 'start' },
        },
    ],
    'documentos-index': [
        {
            element: '.docs-type-grid',
            popover: { title: '1. Tarjetas de categoría documental', description: 'Selecciona la carpeta (albaranes, facturas, RRHH...) para filtrar los documentos del listado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.docs-log-search',
            popover: { title: '2. Buscador documental', description: 'Filtra al instante por ID, cliente, trabajador, estado o nombre de archivo.', side: 'bottom', align: 'end' },
        },
        {
            element: '.docs-log',
            popover: { title: '3. Listado izquierdo de documentos', description: 'Haz clic en cualquier documento de la lista para seleccionarlo y cargar su ficha en el panel derecho.', side: 'right', align: 'start' },
        },
        {
            element: '.docs-detail-card',
            popover: { title: '4. Panel derecho de detalle y visor', description: 'Muestra los metadatos detectados (cliente, OT, fecha, número) y las acciones del documento seleccionado.', side: 'left', align: 'start' },
        },
        {
            element: '.docs-detail-actions',
            popover: { title: '5. Botones del panel derecho', description: 'Desde esta botonera puedes Abrir/Previsualizar el PDF, Descargarlo, Editar sus metadatos o Eliminarlo.', side: 'top', align: 'end' },
        },
    ],
    'puestos-index': [
        {
            element: '.puestos-btn--epi',
            popover: { title: '1. Catálogo de EPIs', description: 'Accede al catálogo general de Equipos de Protección Individual para crearlos o vincularlos al almacén.', side: 'bottom', align: 'end' },
        },
        {
            element: '.puestos-kpi-grid',
            popover: { title: '2. Tarjetas de resumen superiores', description: 'Resumen en tiempo real de Puestos activos (y cuántos tienen matriz completa), Personal adscrito, Dotaciones EPI vinculadas y Normativa aplicable.', side: 'bottom', align: 'start' },
        },
        {
            element: '.create-toolbar__input',
            popover: { title: '3. Crear Nuevo Puesto', description: 'Escribe el nombre del perfil (ej. SOLDADOR/A) y pulsa Crear Nuevo Puesto para añadirlo al catálogo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#search-puestos-input',
            popover: { title: '4. Buscador en vivo', description: 'Filtra al instante las tarjetas de perfiles formativos por nombre.', side: 'bottom', align: 'end' },
        },
        {
            element: '.puesto-card .puesto-card__top',
            popover: { title: '5. Tarjeta de Perfil: Código y Estado', description: 'Muestra el ID del perfil, su revisión vigente de documento EPI y si la matriz está "Matriz Completa" o "En Configuración".', side: 'top', align: 'start' },
        },
        {
            element: '.puesto-card .puesto-stats',
            popover: { title: '6. Tarjeta de Perfil: Etiquetas interactivas', description: 'Pulsa en "cursos req." para ir directo a configurar sus cursos, en "EPIs" para su dotación de EPIs, o en "empleados" para ver quién tiene este perfil.', side: 'top', align: 'start' },
        },
        {
            element: '.puesto-icon-btn--pdf',
            popover: { title: '7. Botón Ficha Oficial EPIs (PDF)', description: 'Genera o abre directamente el documento oficial en PDF con los EPIs obligatorios del puesto.', side: 'top', align: 'end' },
        },
        {
            element: '.puesto-icon-btn--audit',
            popover: { title: '8. Botón Matriz de Auditoría', description: 'Abre la tabla cruzada de Trabajadores × Cursos obligatorios para revisar cumplimientos.', side: 'top', align: 'end' },
        },
        {
            element: '.puesto-icon-btn--config',
            popover: { title: '9. Botón Configurar Cursos y EPIs', description: 'Entra a la edición del perfil para marcar qué formación y qué EPIs exige este puesto.', side: 'top', align: 'end' },
        },
        {
            element: '.puesto-icon-btn--delete',
            popover: { title: '10. Botón Eliminar Puesto', description: 'Elimina el perfil formativo si ya no es necesario.', side: 'top', align: 'end' },
        },
        {
            element: '.protocol-banner',
            popover: { title: '11. Protocolo SST', description: 'Recordatorio de homologación y asignación automática al vincular este perfil a un trabajador.', side: 'top', align: 'start' },
        },
    ],
    'puestos-edit': [
        {
            element: '.header-title-input',
            popover: { title: '1. Nombre del perfil formativo', description: 'Modifica el título del puesto directamente en la cabecera.', side: 'bottom', align: 'start' },
        },
        {
            element: '#puesto-tabs',
            popover: { title: '2. Pestañas Cursos y EPIs', description: 'Cambia entre los Cursos obligatorios y los EPIs prescritos.', side: 'bottom', align: 'start' },
        },
        {
            element: '#search-cursos-input',
            tabClick: '#puesto-tabs .tab-btn[data-tab="cursos"]',
            popover: { title: '3. Pestaña 1: Buscador de cursos', description: 'Filtra cursos por nombre dentro de la matriz.', side: 'bottom', align: 'start' },
        },
        {
            element: '#cursos-categories-grid',
            tabClick: '#puesto-tabs .tab-btn[data-tab="cursos"]',
            popover: { title: '4. Pestaña 1: Matriz de cursos por categoría', description: 'Marca o desmarca los cursos obligatorios para este perfil profesional.', side: 'top', align: 'start' },
        },
        {
            element: '#search-epis-input',
            tabClick: '#puesto-tabs .tab-btn[data-tab="epis"]',
            popover: { title: '5. Pestaña 2: Buscador y categoría de EPIs', description: 'Filtra el catálogo disponible por nombre o categoría.', side: 'bottom', align: 'start' },
        },
        {
            element: '#epi-available-list',
            tabClick: '#puesto-tabs .tab-btn[data-tab="epis"]',
            popover: { title: '6. Pestaña 2: Catálogo de EPIs disponibles', description: 'Haz clic para añadir EPIs del catálogo a la dotación obligatoria del puesto.', side: 'top', align: 'start' },
        },
        {
            element: '#epi-assigned-list',
            tabClick: '#puesto-tabs .tab-btn[data-tab="epis"]',
            popover: { title: '7. Dotación asignada y cantidades', description: 'Ajusta las unidades obligatorias de cada EPI.', side: 'top', align: 'end' },
        },
        {
            element: '#epi-prescritos-text',
            tabClick: '#puesto-tabs .tab-btn[data-tab="epis"]',
            popover: { title: '8. Texto de EPIs prescritos y Homologación PDF', description: 'Personaliza el texto de EPIs prescritos y abre la ventana de homologación (incluye su propia guía ?) para generar la ficha oficial en PDF.', side: 'top', align: 'end' },
        },
    ],
    'puestos-auditoria': [
        {
            element: '.audit-hero',
            popover: { title: '1. Auditoría de cumplimiento', description: 'Exporta la matriz completa a CSV o regresa a editar el perfil formativo.', side: 'bottom', align: 'start' },
        },
        {
            element: '.matrix-table thead',
            popover: { title: '2. Columnas de la matriz', description: 'Cada fila es un Trabajador/ID/DNI con su Departamento y Puesto, y cada columna un Curso obligatorio del perfil.', side: 'top', align: 'start' },
        },
        {
            element: '.matrix-table tbody',
            popover: { title: '3. Celdas interactivas (ventana de detalle)', description: 'Haz clic en cualquier celda para abrir la ventana correspondiente (incluye su propia guía ?) y consultar fecha de realización, vencimiento y días restantes.', side: 'top', align: 'start' },
        },
    ],
    'epis-index': [
        {
            element: '#btn-open-modal',
            popover: { title: '1. Botón Crear Nuevo EPI', description: 'Abre la ventana correspondiente (incluye su propia guía ?) para dar de alta un EPI y vincularlo al inventario.', side: 'left', align: 'start' },
        },
        {
            element: '#epi-search',
            popover: { title: '2. Buscador de EPIs', description: 'Filtra el catálogo al instante por nombre o descripción del equipo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#epi-filter-categoria',
            popover: { title: '3. Filtro por categoría', description: 'Acota los EPIs por categoría PRL (protección craneal, ocular, manos, pies, altura...).', side: 'bottom', align: 'start' },
        },
        {
            element: '#epi-toggle-inactive',
            popover: { title: '4. Mostrar inactivos', description: 'Activa esta opción para consultar también los EPIs dados de baja.', side: 'bottom', align: 'end' },
        },
        {
            element: '#epis-catalog',
            popover: { title: '5. Tarjetas del catálogo EPI y acciones', description: 'Cada tarjeta muestra categoría, stock real vinculado en almacén, puestos que lo exigen y botones para Editar (abre la ventana correspondiente con su guía ?) o Dar de baja.', side: 'top', align: 'start' },
        },
    ],
    'modal-personal-bulk-curso': [
        {
            element: '#bulk-modal-count-text',
            popover: { title: '1. Trabajadores seleccionados', description: 'Confirma cuántos trabajadores recibirán este curso de forma masiva.', side: 'bottom', align: 'start' },
        },
        {
            element: '#bulk_curso_id',
            popover: { title: '2. Curso, fecha y aptitud', description: 'Elige el curso, fecha, estado y nota opcional.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-submit-bulk-modal',
            popover: { title: '3. Confirmar asignación masiva', description: 'Aplica el curso a toda la selección y actualiza sus expedientes formativos.', side: 'top', align: 'end' },
        },
    ],
    'modal-personal-bulk-depto': [
        {
            element: '#bulk_departamento',
            popover: { title: '1. Seleccionar departamentos', description: 'Marca uno o varios departamentos destino para reasignar a los trabajadores seleccionados.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-submit-depto-modal',
            popover: { title: '2. Aplicar cambio masivo', description: 'Actualiza el departamento de toda la selección al instante.', side: 'top', align: 'end' },
        },
    ],
    'modal-personal-bulk-selected': [
        {
            element: '#selected-workers-list',
            popover: { title: '1. Lista de seleccionados', description: 'Revisa quién está incluido y quita trabajadores concretos sin volver a buscarlos en la tabla.', side: 'top', align: 'start' },
        },
        {
            element: '#btn-clear-all-selected',
            popover: { title: '2. Limpiar todo', description: 'Vacía la selección completa de trabajadores.', side: 'bottom', align: 'end' },
        },
    ],
    'modal-personal-deptos': [
        {
            element: '#new-depto-name',
            popover: { title: '1. Crear nuevo departamento', description: 'Escribe el nombre y pulsa el botón para añadirlo al instante.', side: 'bottom', align: 'start' },
        },
        {
            element: '#manage-deptos-list',
            popover: { title: '2. Listado de departamentos', description: 'Consulta o elimina departamentos existentes sin perder el formulario del trabajador.', side: 'top', align: 'start' },
        },
    ],
    'modal-personal-puesto-editar': [
        {
            element: '#pt-edit-nombre',
            popover: { title: '1. Nombre y periodicidad', description: 'Modifica el nombre del puesto y los meses de revisión médica.', side: 'bottom', align: 'start' },
        },
        {
            element: '#pt-edit-overlay button[type="submit"]',
            popover: { title: '2. Guardar cambios', description: 'Actualiza el puesto y recalcula la periodicidad médica asociada.', side: 'top', align: 'end' },
        },
    ],
    'modal-puesto-config-pdf': [
        {
            element: '#form-config-pdf',
            popover: { title: '1. Parametrización y homologación PDF', description: 'Define código de documento, revisión, texto legal/notas y homologa una nueva revisión oficial de la ficha EPI del puesto.', side: 'top', align: 'start' },
        },
        {
            element: '#form-config-pdf button[type="submit"]',
            popover: { title: '2. Homologar documento', description: 'Genera la nueva revisión oficial y la deja registrada en el historial del puesto.', side: 'top', align: 'end' },
        },
    ],
    'modal-puesto-auditoria-detalle': [
        {
            element: '#modal-estado-texto',
            popover: { title: '1. Estado de cumplimiento', description: 'Muestra si el curso está Vigente, En Aviso, Caducado, No Apto o Pendiente para ese trabajador.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modal-fecha-realizacion',
            popover: { title: '2. Fechas y días restantes', description: 'Consulta la fecha de realización, fecha de vencimiento y los días restantes.', side: 'top', align: 'start' },
        },
    ],
    'modal-epi-crear': [
        {
            element: '#create-inv-combobox',
            popover: { title: '1. Vincular a artículo de inventario', description: 'Busca y selecciona en esta pantalla el artículo/variante del almacén para descontar stock al entregar EPIs.', side: 'bottom', align: 'start' },
        },
        {
            element: '#create-epi-nombre',
            popover: { title: '2. Nombre, categoría y descripción', description: 'Define el nombre oficial del EPI, su categoría PRL y notas técnicas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#form-create-epi button[type="submit"]',
            popover: { title: '3. Guardar ítem EPI', description: 'Registra el EPI en el catálogo para poder prescribirlo en los Perfiles Formativos.', side: 'top', align: 'end' },
        },
    ],
    'modal-epi-editar': [
        {
            element: '#edit-inv-combobox',
            popover: { title: '1. Artículo vinculado', description: 'Cambia o revisa el artículo de inventario asociado al EPI.', side: 'bottom', align: 'start' },
        },
        {
            element: '#edit-epi-nombre',
            popover: { title: '2. Nombre, categoría y descripción', description: 'Actualiza el nombre del equipo, su categoría o su descripción.', side: 'bottom', align: 'start' },
        },
        {
            element: '#form-edit-epi button[type="submit"]',
            popover: { title: '3. Guardar cambios', description: 'Actualiza el EPI en todos los puestos donde esté asignado.', side: 'top', align: 'end' },
        },
    ],
    'modal-curso-historial': [
        {
            element: '#history-timeline',
            popover: { title: '1. Línea temporal de renovaciones', description: 'Muestra todas las ediciones, fechas de realización, aptitudes y certificados históricos de este curso para el trabajador.', side: 'top', align: 'start' },
        },
    ],
    'cursos-index': [
        {
            element: 'a[href*="cursos/create"]',
            popover: { title: '1. Nuevo Curso', description: 'Crea un curso formativo nuevo indicando categoría, validez en meses y días de aviso.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="cursos/gestion"]',
            popover: { title: '2. Gestionar Cursos', description: 'Abre el listado completo de cursos para editarlos, ver asistentes o eliminarlos.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="epis"]',
            popover: { title: '3. Gestionar EPI', description: 'Accede al catálogo de EPIs y su vinculación con el stock de almacén.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="puestos"]',
            popover: { title: '4. Perfiles Formativos (Puestos)', description: 'Configura qué cursos y EPIs son obligatorios según cada puesto de trabajo.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="alertas"]',
            popover: { title: '5. Configurar Alertas PRL', description: 'Define destinatarios y periodicidad de los avisos automáticos por correo.', side: 'bottom', align: 'end' },
        },
        {
            element: '#js-worker-search',
            popover: { title: '6. Buscar trabajador', description: 'Filtra el directorio de plantilla por nombre para consultar o editar su expediente formativo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#js-worker-depto',
            popover: { title: '7. Filtro por departamento', description: 'Acota los trabajadores visibles a un departamento concreto.', side: 'bottom', align: 'start' },
        },
        {
            element: '#js-worker-status-grid, #js-worker-status-sidebar',
            popover: { title: '8. Filtro por estado formativo', description: 'Filtra rápidamente trabajadores con cursos caducados, en aviso, sin revisar o al día.', side: 'bottom', align: 'start' },
        },
        {
            element: '#js-toggle-inactive-grid, #js-toggle-inactive-sidebar',
            popover: { title: '9. Mostrar inactivos', description: 'Activa o desactiva la visualización de trabajadores dados de baja.', side: 'bottom', align: 'start' },
        },
        {
            element: '#puestos-chip-container',
            popover: { title: '10. Perfiles Formativos asignados', description: 'Cuando seleccionas un trabajador, aquí ves sus puestos asignados, su PDF oficial de EPIs y el botón para añadir o quitar perfiles.', side: 'top', align: 'start' },
        },
        {
            element: '.course-comment-input',
            popover: { title: '11. Expediente de cursos del trabajador', description: 'En cada fila de curso puedes marcar fecha de realización, aptitud, subir certificado PDF, ver historial de renovaciones y guardar observaciones.', side: 'top', align: 'start' },
        },
    ],
    'cursos-create': [
        {
            element: '#categoria',
            popover: { title: '1. Categoría del curso', description: 'Elige una categoría existente de la lista o escribe una nueva para agrupar el curso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#nombre',
            popover: { title: '2. Nombre oficial del curso', description: 'Título formativo (ej. Trabajos en Altura, PRL 20h).', side: 'bottom', align: 'start' },
        },
        {
            element: '#descripcion',
            popover: { title: '3. Descripción', description: 'Detalles del contenido o normativa aplicable al curso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#meses_validez',
            popover: { title: '4. Meses de validez', description: 'Si el curso caduca, indica cuántos meses dura (déjalo vacío si no caduca).', side: 'bottom', align: 'start' },
        },
        {
            element: '#dias_aviso_previo',
            popover: { title: '5. Días de aviso previo', description: 'Define con cuántos días de antelación pasará a estado "En Aviso" antes de caducar.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '6. Guardar curso', description: 'Crea el curso en el catálogo para poder asignarlo a trabajadores y perfiles formativos.', side: 'top', align: 'end' },
        },
    ],
    'cursos-edit': [
        {
            element: '#categoria',
            popover: { title: '1. Categoría', description: 'Modifica la agrupación del curso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#nombre',
            popover: { title: '2. Nombre del curso', description: 'Actualiza el título oficial.', side: 'bottom', align: 'start' },
        },
        {
            element: '#descripcion',
            popover: { title: '3. Descripción', description: 'Actualiza las notas o descripción del curso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#meses_validez',
            popover: { title: '4. Validez y días de aviso', description: 'Ajusta la caducidad en meses o los días de preaviso para alertas.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar cambios', description: 'Actualiza los parámetros del curso en todo el catálogo.', side: 'top', align: 'end' },
        },
    ],
    'cursos-show': [
        {
            element: '.curso-meta',
            popover: { title: '1. Metadatos del curso', description: 'Muestra cuántos trabajadores lo tienen asignado, su validez en meses y los días de aviso previo.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="cursos"][href*="edit"]',
            popover: { title: '2. Botón Editar curso', description: 'Abre el formulario para modificar nombre, categoría o validez.', side: 'bottom', align: 'end' },
        },
        {
            element: 'a[href*="export"]',
            popover: { title: '3. Botones Exportar CSV y PDF', description: 'Descarga el listado completo de asistentes con sus fechas y estados en CSV o PDF oficial.', side: 'bottom', align: 'end' },
        },
        {
            element: '.table thead',
            popover: { title: '4. Columnas de asistentes', description: 'ID RRHH, Trabajador, Departamento, Puesto, DNI/NIE, Teléfono, Fecha Realización, Caducidad y Estado.', side: 'top', align: 'start' },
        },
        {
            element: '.table tbody tr:first-child',
            popover: { title: '5. Acciones por asistente (ventana historial)', description: 'Pulsa el nombre para ir a su ficha formativa o el botón de historial para ver todas sus renovaciones (incluye su propia guía ?).', side: 'top', align: 'start' },
        },
    ],
    'cursos-gestion': [
        {
            element: '#buscador-gestion',
            popover: { title: '1. Buscador en vivo', description: 'Filtra al instante la tabla por nombre de curso o categoría.', side: 'bottom', align: 'start' },
        },
        {
            element: '#tabla-gestion thead',
            popover: { title: '2. Columnas de gestión', description: 'Muestra Categoría, Nombre del curso, Validez, Trabajadores asignados y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '#tabla-gestion tbody tr:first-child',
            popover: { title: '3. Botones de fila', description: 'Consulta la ficha de asistentes, edita los datos del curso o elimínalo si no está en uso.', side: 'top', align: 'start' },
        },
    ],
    'cursos-alertas': [
        {
            element: '.card-header',
            popover: { title: '1. Cabecera y contadores de alertas', description: 'Resumen de trabajadores con cursos caducados, próximos a caducar o marcados como No Apto.', side: 'bottom', align: 'start' },
        },
        {
            element: '.table thead',
            popover: { title: '2. Columnas de caducidad', description: 'Trabajador, Curso, Fecha realización, Fecha caducidad y Estado (En Aviso, Caducado o No Apto).', side: 'top', align: 'start' },
        },
        {
            element: '.table tbody tr:first-child',
            popover: { title: '3. Acceso directo a expediente', description: 'Haz clic en el trabajador para renovar su certificado o actualizar su fecha.', side: 'top', align: 'start' },
        },
    ],
    'cursos-config-alertas': [
        {
            element: 'form[action*="manual"]',
            popover: { title: '1. Botones de envíos manuales inmediatos', description: 'Lanzan al instante el correo de Reporte de Caducidades o Aviso de Pendientes sin esperar al envío programado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.config-layout',
            popover: { title: '2. Destinatarios y Frecuencia', description: 'Añade o quita correos de PRL a la izquierda y configura día y hora de envío automático a la derecha.', side: 'top', align: 'start' },
        },
        {
            element: '.config-card button[type="submit"]',
            popover: { title: '3. Guardar configuración', description: 'Guarda los parámetros de envío automático para futuras ejecuciones.', side: 'top', align: 'end' },
        },
    ],
    'dashboard': [
        {
            element: '.dash-project-badge',
            popover: { title: '1. Sede o Proyecto activo', description: 'Confirma siempre si estás operando sobre una sede específica o en Vista Global.', side: 'bottom', align: 'end' },
        },
        {
            element: '.dash-hero-actions a[href*="profile"]',
            popover: { title: '2. Botón Perfil', description: 'Accede a tu ficha de usuario para cambiar avatar o contraseña.', side: 'bottom', align: 'end' },
        },
        {
            element: '.dash-kpis-grid',
            popover: { title: '3. Tarjetas de resumen ejecutivas', description: 'Resumen en tiempo real de facturación/albaranado del mes, saldo vivo en bolsas y pedidos, alertas de stock crítico y personal activo.', side: 'bottom', align: 'start' },
        },
        {
            element: '.dash-alerts-grid',
            popover: { title: '4. Paneles de alertas accionables', description: 'Acceso directo en un clic a bolsas próximas a agotarse, presupuestos pendientes o incidencias que requieren acción.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-new-custom-chart',
            popover: { title: '5. Botón Nueva gráfica', description: 'Abre el asistente para crear tus propias gráficas personalizadas eligiendo módulo, métrica, agrupación y tipo de gráfico sin ayuda técnica.', side: 'bottom', align: 'end' },
        },
        {
            element: '#btn-customize-charts',
            popover: { title: '6. Botón Elegir gráficas', description: 'Marca o desmarca qué gráficas concretas quieres ver en tu panel según tus preferencias (se guarda automáticamente para tu usuario).', side: 'bottom', align: 'end' },
        },
        {
            element: '#btn-toggle-all-charts',
            popover: { title: '7. Botón Ocultar o Mostrar gráficas', description: 'Esconde o despliega de un clic todo el bloque de gráficas sin perder tu selección individual.', side: 'bottom', align: 'end' },
        },
        {
            element: '#dash-charts-grid',
            popover: { title: '8. Gráficas de la sede activa', description: 'Muestran la evolución mensual por estado de albaranes y presupuestos, la evolución de salud del inventario (óptimo, reposición y crítico), la vigencia de cursos y tus gráficas personalizadas filtradas por tu sede activa.', side: 'top', align: 'start' },
        },
        {
            element: '#dashboard-grid',
            popover: { title: '9. Tarjetas de módulos y personalización', description: 'Cada tarjeta abre un módulo del ERP. Puedes reordenarlas con las flechas o arrastrando según tu flujo diario; el indicador superior confirma que se guardó tu orden.', side: 'top', align: 'start' },
        },
    ],
    'modal-dashboard-custom-chart': [
        {
            element: '#custom-chart-title',
            popover: { title: '1. Título de la gráfica', description: 'Escribe un nombre claro para identificar la nueva gráfica en tu panel.', side: 'bottom', align: 'start' },
        },
        {
            element: '#custom-chart-source',
            popover: { title: '2. Módulo o datos a analizar', description: 'Elige de qué apartado quieres sacar la información; solo aparecerán los módulos a los que tienes permiso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#custom-chart-metric',
            popover: { title: '3. Qué quieres medir', description: 'Selecciona si prefieres contar registros o sumar importes económicos según el módulo elegido.', side: 'bottom', align: 'start' },
        },
        {
            element: '#custom-chart-group',
            popover: { title: '4. Cómo agrupar los resultados', description: 'Define si quieres ver los datos repartidos por mes, estado, cliente, departamento, puesto, familia o ubicación.', side: 'bottom', align: 'start' },
        },
        {
            element: '#custom-chart-type',
            popover: { title: '5. Tipo de visualización', description: 'Escoge entre barras, línea de tendencia o gráfico circular según te resulte más cómodo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#custom-chart-range-wrap',
            popover: { title: '6. Periodo de tiempo', description: 'Limita los datos a los últimos meses, al año en curso o a todo el histórico disponible.', side: 'top', align: 'start' },
        },
        {
            element: '#custom-chart-limit-wrap',
            popover: { title: '7. Resultados a mostrar', description: 'Cuando agrupas por cliente, centro de coste, curso, ubicación o categoría, elige si mostrar solo los primeros resultados (Top 5, 8, 12 o 20) o todos.', side: 'top', align: 'start' },
        },
        {
            element: '#btn-save-custom-chart',
            popover: { title: '8. Guardar y mostrar al instante', description: 'Crea la gráfica y la añade inmediatamente a tu panel respetando tu sede activa.', side: 'top', align: 'end' },
        },
    ],
    'activity-log-index': [
        {
            element: '.audit-stats',
            popover: { title: '1. Contador de eventos auditados', description: 'Muestra el total de registros trazados con el filtro actual.', side: 'left', align: 'start' },
        },
        {
            element: '.audit-filters, form',
            popover: { title: '2. Buscador y filtros', description: 'Filtra por responsable, módulo afectado, tipo de acción (creación, edición, borrado) o rango de fechas.', side: 'bottom', align: 'start' },
        },
        {
            element: '.audit-card table thead',
            popover: { title: '3. Columnas de la auditoría', description: 'Registro Horario, Responsable, Acción, Módulo / Registro y Detalle de Modificaciones.', side: 'top', align: 'start' },
        },
        {
            element: '.audit-card table tbody tr:first-child',
            popover: { title: '4. Inspección de cambios', description: 'Cada fila muestra los valores exactos antes y después de la modificación.', side: 'top', align: 'start' },
        },
    ],
    'admin-orphans-index': [
        {
            element: '.orphans-kpi',
            popover: { title: '1. Tarjetas de resumen de huérfanos', description: 'Muestran el total de registros sin sede válida detectados y cuántos tienen sugerencia automática.', side: 'bottom', align: 'end' },
        },
        {
            element: '.orphans-module-card',
            popover: { title: '2. Tarjetas por módulo', description: 'Haz clic en cualquier tarjeta para filtrar al instante los registros huérfanos de ese módulo concreto.', side: 'bottom', align: 'start' },
        },
        {
            element: '#area',
            popover: { title: '3. Filtros por Área y Módulo', description: 'Acota los registros huérfanos por bloque funcional o tabla concreta.', side: 'bottom', align: 'start' },
        },
        {
            element: '#motivo',
            popover: { title: '4. Filtro por Motivo y Texto', description: 'Filtra por motivo (sin sede, proyecto inexistente o relación rota) o busca por texto/ID.', side: 'bottom', align: 'start' },
        },
        {
            element: '#bulk-form',
            popover: { title: '5. Asignación o borrado masivo', description: 'Marca varios registros con esta opción y asígnalos al listado o elimínalos en lote.', side: 'bottom', align: 'start' },
        },
        {
            element: '.orphans-table thead',
            popover: { title: '6. Columnas de la tabla', description: 'Área / Módulo, ID, Referencia y contexto, Motivo, Sede sugerida, Fecha creación y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.orphans-table tbody tr:first-child',
            popover: { title: '7. Botones de fila y ventana Detalle', description: 'Pulsa Detalle para abrir la ventana correspondiente (incluye su propia guía ?), Aplicar sugerida o Rescatar/Eliminar.', side: 'top', align: 'start' },
        },
    ],
    'herramientas-alertas-index': [
        {
            element: '.dash-actions button[onclick*="print"]',
            popover: { title: '1. Botón Imprimir panel', description: 'Imprime o guarda en PDF el resumen completo de alertas activas de herramientas y equipos.', side: 'bottom', align: 'end' },
        },
        {
            element: '.dash-actions a[href*="configuracion"]',
            popover: { title: '2. Botón Configurar destinatarios', description: 'Abre la pantalla para añadir correos receptores y definir la frecuencia de envío automático.', side: 'bottom', align: 'end' },
        },
        {
            element: '.dash-actions a[href*="enviar"]',
            popover: { title: '3. Botón Enviar reporte ahora', description: 'Dispara manualmente en este instante el correo con todas las alertas activas.', side: 'bottom', align: 'end' },
        },
        {
            element: '.dash-panel.panel-red',
            popover: { title: '4. Panel Rojo: Caducados y Críticos', description: 'Agrupa los calibrables con certificado vencido, equipos bloqueados o incidencias urgentes que requieren acción inmediata.', side: 'top', align: 'start' },
        },
        {
            element: '.dash-panel.panel-amber',
            popover: { title: '5. Panel Ámbar: Próximos a vencer', description: 'Lista los equipos cuya calibración o revisión preventiva caduca pronto para planificar su renovación a tiempo.', side: 'top', align: 'start' },
        },
        {
            element: '.dash-panel.panel-blue',
            popover: { title: '6. Panel Azul: Preventivos programados', description: 'Muestra los mantenimientos e inspecciones periódicas planificadas en el calendario.', side: 'top', align: 'start' },
        },
    ],
    'herramientas-alertas-config': [
        {
            element: '.config-btn-orange',
            popover: { title: '1. Botones de envíos manuales', description: 'Permite enviar al instante el correo con caducidades o partes de avería sin esperar al envío programado.', side: 'bottom', align: 'start' },
        },
        {
            element: '#email_input',
            popover: { title: '2. Campo añadir destinatario', description: 'Escribe un correo y pulsa el botón para sumarlo al listado.', side: 'bottom', align: 'start' },
        },
        {
            element: '#email_list',
            popover: { title: '3. Lista de destinatarios', description: 'Revisa o elimina los correos que recibirán las alertas automáticas.', side: 'top', align: 'start' },
        },
        {
            element: 'form button[type="submit"]',
            popover: { title: '4. Guardar configuración', description: 'Guarda destinatarios, frecuencia y días de preaviso.', side: 'top', align: 'end' },
        },
    ],
    'calibrables-index': [
        {
            element: '.cal-actions a.cal-btn-soft',
            popover: { title: '1. Botón Exportar CSV', description: 'Descarga el inventario metrológico filtrado con fechas de calibración y estado.', side: 'bottom', align: 'end' },
        },
        {
            element: '.cal-actions a[href*="create"]',
            popover: { title: '2. Botón Nuevo Calibrable', description: 'Da de alta un nuevo equipo de medición con su periodicidad de calibración.', side: 'bottom', align: 'end' },
        },
        {
            element: '.cal-kpis',
            popover: { title: '3. Tarjetas de resumen metrológicas', description: 'Muestran el total de calibrables, los próximos a vencer (ámbar) y los caducados/bloqueados (rojo).', side: 'bottom', align: 'start' },
        },
        {
            element: '.cal-filters input[name="buscar"]',
            popover: { title: '4. Buscador de texto', description: 'Busca por nombre, código, nº de serie, marca o modelo.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cal-filters select[name="estado"]',
            popover: { title: '5. Filtros por Estado, Ubicación, Alerta, Depto y Clase', description: 'Combina los desplegables y pulsa Filtrar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cal-grid .cal-card-compact',
            popover: { title: '6. Tarjeta del equipo calibrable', description: 'Cada tarjeta resume el estado metrológico, datos clave y accesos rápidos.', side: 'top', align: 'start' },
        },
        {
            element: '.cal-grid .cal-card-compact .cal-dropdown',
            popover: { title: '7. Selector rápido de Estado', description: 'Despliega el menú para cambiar el estado operativo desde la ventana de actualización (incluye su propia guía ?).', side: 'left', align: 'start' },
        },
        {
            element: '.cal-grid .cal-card-compact .cal-btn-cam',
            popover: { title: '8. Botón Foto del equipo', description: 'Abre la fotografía del aparato en grande para identificarlo visualmente.', side: 'left', align: 'start' },
        },
        {
            element: '.cal-grid .cal-card-compact .cal-card-actions a',
            popover: { title: '9. Botón Ver Ficha / Certificados', description: 'Entra en la ficha completa con su QR y bitácora de certificados.', side: 'top', align: 'start' },
        },
        {
            element: '.cal-grid .cal-card-compact .cal-card-actions button[onclick*="openQuickAssignModal"]',
            popover: { title: '10. Botón Asignar Custodio', description: 'Abre la ventana de asignación (incluye su propia guía ?) para entregar o reasignar el equipo a un trabajador.', side: 'top', align: 'end' },
        },
    ],
    'calibrables-form': [
        {
            element: 'input[name="nombre"]',
            popover: { title: '1. Identificación del instrumento', description: 'Completa nombre, instrumento, estado, código, nº de serie, marca, modelo y departamento.', side: 'bottom', align: 'start' },
        },
        {
            element: '#clase_select',
            popover: { title: '2. Clase', description: 'Selecciona la clasificación o pulsa el botón azul (+) para añadir una nueva al instante (incluye su propia guía ?).', side: 'bottom', align: 'start' },
        },
        {
            element: '#ubicacion_id_select',
            popover: { title: '3. Ubicación y Custodio', description: 'Asigna trabajador responsable y ubicación física, o créala al vuelo con el botón (+).', side: 'bottom', align: 'start' },
        },
        {
            element: 'input[name="rango_medida"]',
            popover: { title: '4. Parámetros metrológicos', description: 'Define rango de medida, clase de exactitud, tolerancia e incertidumbre.', side: 'top', align: 'start' },
        },
        {
            element: 'input[name="ultima_calibracion"]',
            popover: { title: '5. Fechas de calibración y Certificado PDF', description: 'Indica última calibración, próxima calibración, nº certificado, laboratorio y adjunta el PDF.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '6. Guardar equipo calibrable', description: 'Registra o actualiza el aparato en el control metrológico de la sede.', side: 'top', align: 'end' },
        },
    ],
    'calibrables-show': [
        {
            element: '.cal-detail-actions a.cal-btn-soft',
            popover: { title: '1. Botón Volver al listado', description: 'Regresa a la parrilla de equipos calibrables.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cal-detail-actions a[href*="edit"]',
            popover: { title: '2. Botón Editar ficha', description: 'Modifica datos técnicos, custodio o periodicidad de calibración.', side: 'bottom', align: 'end' },
        },
        {
            element: '.cal-detail-actions button[data-target="#event-modal"]',
            popover: { title: '3. Botón Añadir Registro', description: 'Abre la ventana correspondiente (incluye su propia guía ?) para subir un nuevo certificado o reportar un fallo.', side: 'bottom', align: 'end' },
        },
        {
            element: '.cal-status',
            popover: { title: '4. Panel de estado y semaforización', description: 'Indica de un vistazo si el equipo está calibrado, próximo a vencer o caducado.', side: 'bottom', align: 'start' },
        },
        {
            element: '.cal-panel:nth-of-type(1)',
            popover: { title: '5. Panel de Identificación', description: 'Resume nombre, instrumento, código, número de serie, marca, modelo, ubicación y trabajador custodio.', side: 'top', align: 'start' },
        },
        {
            element: '.cal-panel:nth-of-type(2)',
            popover: { title: '6. Código QR Metrológico', description: 'Descarga o imprime el código QR para verificar al instante desde el móvil el estado de calibración del aparato.', side: 'left', align: 'start' },
        },
        {
            element: '.cal-panel:nth-of-type(3)',
            popover: { title: '7. Panel de Metrología y Trazabilidad', description: 'Muestra rango de medida, exactitud, tolerancia, fechas de última y próxima calibración y enlace al certificado PDF.', side: 'top', align: 'start' },
        },
        {
            element: '.cal-panel:nth-of-type(4)',
            popover: { title: '8. Historial de movimientos y certificados', description: 'Bitácora cronológica con todas las calibraciones, cambios de custodio, averías y adjuntos registrados.', side: 'top', align: 'start' },
        },
    ],
    'equipos-index': [
        {
            element: '.it-header-actions a.it-btn-soft, .it-header-actions a:not([href*="create"])',
            popover: { title: '1. Botón Exportar CSV', description: 'Descarga el inventario informático completo con custodios y números de serie.', side: 'bottom', align: 'end' },
        },
        {
            element: '.it-header-actions a[href*="create"]',
            popover: { title: '2. Botón Nuevo Equipo IT', description: 'Da de alta un ordenador, móvil, tablet o periférico.', side: 'bottom', align: 'end' },
        },
        {
            element: '.it-kpis',
            popover: { title: '3. Tarjetas de resumen de Parque IT', description: 'Resumen de equipos totales, incidencias/bajas, disponibles y asignados a personal.', side: 'bottom', align: 'start' },
        },
        {
            element: 'input[name="buscar"]',
            popover: { title: '4. Buscador y filtros combinados', description: 'Filtra por texto, estado, ubicación, alerta, departamento o clase y pulsa Filtrar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.it-grid .it-card-compact',
            popover: { title: '5. Tarjeta de Equipo IT', description: 'Muestra modelo, nº serie, custodio actual, ubicación y estado.', side: 'top', align: 'start' },
        },
        {
            element: '.it-grid .it-card-compact .it-dropdown',
            popover: { title: '6. Selector rápido de Estado', description: 'Despliega el menú para cambiar el estado desde la ventana de actualización (incluye su propia guía ?).', side: 'left', align: 'start' },
        },
        {
            element: '.it-grid .it-card-compact .it-btn-cam',
            popover: { title: '7. Botón Foto', description: 'Muestra la fotografía del dispositivo en pantalla completa.', side: 'left', align: 'start' },
        },
        {
            element: '.it-grid .it-card-compact .it-card-actions a',
            popover: { title: '8. Botón Ver Ficha', description: 'Abre el expediente técnico, QR y partes de incidencia del equipo.', side: 'top', align: 'start' },
        },
        {
            element: '.it-grid .it-card-compact .it-card-actions button[onclick*="openQuickAssignModal"]',
            popover: { title: '9. Botón Asignar / Reasignar', description: 'Abre la ventana de asignación (incluye su propia guía ?) para cambiar el trabajador responsable.', side: 'top', align: 'end' },
        },
    ],
    'equipos-form': [
        {
            element: 'input[name="nombre"]',
            popover: { title: '1. Identificación del dispositivo', description: 'Nombre, código, tipo de equipo, estado, nº de serie, marca, modelo y departamento.', side: 'bottom', align: 'start' },
        },
        {
            element: '#clase_select',
            popover: { title: '2. Clase', description: 'Selecciona o crea nuevas clases desde su ventana rápida (+).', side: 'bottom', align: 'start' },
        },
        {
            element: '#ubicacion_id_select',
            popover: { title: '3. Ubicación y Custodio', description: 'Asigna trabajador y ubicación física o crea una nueva con (+).', side: 'bottom', align: 'start' },
        },
        {
            element: 'input[name="procesador"]',
            popover: { title: '4. Especificaciones técnicas y garantía', description: 'Procesador, RAM, almacenamiento, sistema operativo, MAC y fechas de compra/garantía.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar equipo IT', description: 'Registra o actualiza el equipo informático en la sede activa.', side: 'top', align: 'end' },
        },
    ],
    'equipos-show': [
        {
            element: '.asset-detail-actions a.detail-btn-soft',
            popover: { title: '1. Botón Volver al listado', description: 'Regresa al catálogo de equipos informáticos.', side: 'bottom', align: 'start' },
        },
        {
            element: '.asset-detail-actions a[href*="edit"]',
            popover: { title: '2. Botón Editar equipo', description: 'Actualiza especificaciones técnicas o custodio asignado.', side: 'bottom', align: 'end' },
        },
        {
            element: '.asset-detail-actions button[data-target="#event-modal"]',
            popover: { title: '3. Botón Añadir incidencia / parte IT', description: 'Abre la ventana de partes (incluye su propia guía ?) para registrar averías, reparaciones o entregas.', side: 'bottom', align: 'end' },
        },
        {
            element: '.equip-panel:nth-of-type(1)',
            popover: { title: '4. Panel de Identificación y Custodia', description: 'Muestra nombre, código interno, número de serie, tipo de equipo, ubicación y trabajador responsable actual.', side: 'top', align: 'start' },
        },
        {
            element: '.equip-panel:nth-of-type(2)',
            popover: { title: '5. Panel de Especificaciones Técnicas', description: 'Detalla procesador, memoria RAM, almacenamiento, sistema operativo, dirección MAC/IP y fechas de garantía.', side: 'top', align: 'start' },
        },
        {
            element: '.equip-panel:nth-of-type(3)',
            popover: { title: '6. Historial de incidencias y partes', description: 'Registro cronológico de reparaciones, averías, entregas y archivos adjuntos del equipo informático.', side: 'top', align: 'start' },
        },
    ],
    'planta-index': [
        {
            element: '.plant-actions a.plant-btn-soft',
            popover: { title: '1. Botón Exportar CSV', description: 'Descarga el inventario completo de maquinaria y herramienta de planta.', side: 'bottom', align: 'end' },
        },
        {
            element: '.plant-actions button[data-target="#modalImportarPlanta"]',
            popover: { title: '2. Botón Importar CSV', description: 'Abre el importador CSV (incluye su propia guía ?) para cargar maquinaria en lote.', side: 'bottom', align: 'end' },
        },
        {
            element: '.plant-actions a[href*="create"]',
            popover: { title: '3. Botón Nueva Herramienta', description: 'Registra manualmente una nueva máquina o equipo de planta.', side: 'bottom', align: 'end' },
        },
        {
            element: '.plant-kpis',
            popover: { title: '4. Tarjetas de resumen de Planta', description: 'Resumen de maquinaria total, operativa (verde) y en baja/avería/bloqueo (rojo).', side: 'bottom', align: 'start' },
        },
        {
            element: '.plant-filters',
            popover: { title: '5. Buscador y filtros combinados', description: 'Filtra por texto, estado, familia, ubicación, alerta, departamento o clase y pulsa Filtrar.', side: 'bottom', align: 'start' },
        },
        {
            element: '.plant-grid .plant-card-compact',
            popover: { title: '6. Tarjeta de Maquinaria', description: 'Resume código interno, custodio, ubicación, ciclo preventivo y estado.', side: 'top', align: 'start' },
        },
        {
            element: '.plant-grid .plant-card-compact .plant-dropdown',
            popover: { title: '7. Selector rápido de Estado', description: 'Despliega opciones para cambiar el estado operativo desde la ventana de actualización (incluye su propia guía ?).', side: 'left', align: 'start' },
        },
        {
            element: '.plant-grid .plant-card-compact .plant-btn-cam',
            popover: { title: '8. Botón Foto', description: 'Abre la imagen de la máquina en pantalla completa.', side: 'left', align: 'start' },
        },
        {
            element: '.plant-grid .plant-card-compact .plant-card-actions a',
            popover: { title: '9. Botones Ver Ficha y Manual', description: 'Accede a la ficha completa de la máquina y su manual técnico PDF.', side: 'top', align: 'start' },
        },
        {
            element: '.plant-grid .plant-card-compact .plant-card-actions button[onclick*="openQuickAssignModal"]',
            popover: { title: '10. Botón Asignar / Trasladar', description: 'Abre la ventana de asignación (incluye su propia guía ?) para asignar custodio o ubicación.', side: 'top', align: 'end' },
        },
    ],
    'planta-form': [
        {
            element: 'input[name="nombre"]',
            popover: { title: '1. Identificación de máquina/herramienta', description: 'ID interno, nombre, estado, criticidad, nº serie, marca, modelo y stock/unidad.', side: 'bottom', align: 'start' },
        },
        {
            element: '#clase_select',
            popover: { title: '2. Clase', description: 'Selecciona o crea categorías desde su ventana rápida (+).', side: 'bottom', align: 'start' },
        },
        {
            element: '#ubicacion_id_select',
            popover: { title: '3. Ubicación y Custodio', description: 'Asigna centro de trabajo o responsable, o añade ubicaciones nuevas con (+).', side: 'bottom', align: 'start' },
        },
        {
            element: '#bloqueado',
            popover: { title: '4. Bloqueo de seguridad', description: 'Marca esta casilla e indica el motivo si la máquina debe quedar inmovilizada fuera de servicio.', side: 'bottom', align: 'start' },
        },
        {
            element: 'input[name="potencia"]',
            popover: { title: '5. Datos técnicos y fechas preventivas', description: 'Potencia, tensión, combustible, horas de uso y fechas de mantenimiento/inspección.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '6. Guardar herramienta', description: 'Registra la ficha en el inventario de planta de la sede.', side: 'top', align: 'end' },
        },
    ],
    'planta-show': [
        {
            element: '.asset-detail-actions a.detail-btn-soft',
            popover: { title: '1. Botón Volver al listado', description: 'Regresa al inventario general de maquinaria de planta.', side: 'bottom', align: 'start' },
        },
        {
            element: '.asset-detail-actions a[href*="edit"]',
            popover: { title: '2. Botón Editar máquina', description: 'Modifica ficha técnica, ubicación o ciclo preventivo.', side: 'bottom', align: 'end' },
        },
        {
            element: '.asset-detail-actions button[data-target="#event-modal"]',
            popover: { title: '3. Botón Registrar Parte de Trabajo', description: 'Abre la ventana de partes de trabajo (incluye su propia guía ?) para documentar mantenimientos, averías o revisiones.', side: 'bottom', align: 'end' },
        },
        {
            element: '.qr-box',
            popover: { title: '4. Panel QR para pie de máquina', description: 'Genera y descarga la etiqueta QR; al escanearla, el operario verá los datos y el manual técnico.', side: 'left', align: 'start' },
        },
        {
            element: '.doc-panel',
            popover: { title: '5. Panel de Manual Técnico PDF y botón Subir', description: 'Desde estos botones puedes abrir el manual vigente o subir y sustituir el PDF oficial (incluye su propia guía ?).', side: 'top', align: 'start' },
        },
        {
            element: '.plant-panel:nth-of-type(1)',
            popover: { title: '6. Panel de Identificación', description: 'Muestra código interno, número de serie, marca, modelo, familia, ubicación, custodio y horas de uso.', side: 'top', align: 'start' },
        },
        {
            element: '.plant-panel:nth-of-type(3)',
            popover: { title: '7. Historial de Intervenciones', description: 'Bitácora completa de mantenimientos preventivos, averías, reparaciones y cambios de estado con sus adjuntos.', side: 'top', align: 'start' },
        },
    ],
    'proyecto-index': [
        {
            element: '.btn-create-project',
            popover: { title: '1. Botón Crear nuevo proyecto / sede', description: 'Da de alta una nueva sede o delegación independiente en el ERP.', side: 'left', align: 'start' },
        },
        {
            element: '.proyectos-grid .proyecto-card',
            popover: { title: '2. Tarjeta de proyecto / sede', description: 'Muestra imagen de portada, nombre, localización y metadatos de usuarios asignados.', side: 'top', align: 'start' },
        },
        {
            element: '.proyectos-grid .proyecto-card .proyecto-card__body',
            popover: { title: '3. Botones de cada tarjeta', description: 'Activa la sede como entorno de trabajo actual, entra en su ficha de detalle/usuarios o edita su configuración.', side: 'top', align: 'start' },
        },
    ],
    'proyecto-create': [
        {
            element: '#nombre',
            popover: { title: '1. Nombre del proyecto / sede', description: 'Nombre identificativo de la sede (ej. Delegación Norte, Planta Madrid).', side: 'bottom', align: 'start' },
        },
        {
            element: '#localizacion',
            popover: { title: '2. Localización', description: 'Ciudad o dirección de la sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '#imagen',
            popover: { title: '3. Imagen de portada', description: 'Sube una imagen corporativa opcional para la tarjeta del proyecto.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '4. Guardar proyecto', description: 'Crea la sede y déjala lista para asignar usuarios.', side: 'top', align: 'end' },
        },
    ],
    'proyecto-edit': [
        {
            element: '#nombre',
            popover: { title: '1. Nombre del proyecto', description: 'Modifica el nombre de la sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '#localizacion',
            popover: { title: '2. Localización', description: 'Actualiza la ubicación física.', side: 'bottom', align: 'start' },
        },
        {
            element: '#imagen',
            popover: { title: '3. Portada y Eliminar imagen', description: 'Sube una nueva imagen o marca la casilla para quitar la actual.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '4. Guardar cambios', description: 'Aplica las modificaciones al proyecto sin afectar a sus registros.', side: 'top', align: 'end' },
        },
    ],
    'proyecto-show': [
        {
            element: '.proyecto-show-actions a[href*="index"]',
            popover: { title: '1. Botón Volver al listado', description: 'Regresa a la parrilla general de proyectos y sedes.', side: 'bottom', align: 'start' },
        },
        {
            element: '.proyecto-show-actions a[href*="edit"]',
            popover: { title: '2. Botón Editar sede', description: 'Abre el formulario para cambiar el nombre, localización o imagen de portada del proyecto.', side: 'bottom', align: 'end' },
        },
        {
            element: '.proyecto-main-card',
            popover: { title: '3. Panel de información general', description: 'Muestra el nombre de la delegación, localización física, imagen identificativa y resumen general.', side: 'top', align: 'start' },
        },
        {
            element: 'button[data-target="#modalAddUser"]',
            popover: { title: '4. Botón Asignar Usuario', description: 'Abre la ventana de asignación (incluye su propia guía ?) para conceder acceso a esta sede a nuevos usuarios.', side: 'left', align: 'start' },
        },
        {
            element: '.proyecto-users-card table thead',
            popover: { title: '5. Tabla de usuarios con acceso', description: 'Columnas: Nombre, Correo electrónico, Rol en el ERP, Estado de la cuenta y botón para retirar el acceso a la sede.', side: 'top', align: 'start' },
        },
        {
            element: '.proyecto-users-card table tbody tr:first-child button[type="submit"]',
            popover: { title: '6. Botón Revocar acceso', description: 'Retira al usuario de esta sede concreta sin eliminar su cuenta del sistema.', side: 'left', align: 'start' },
        },
    ],
    'usuarios-index': [
        {
            element: '.btn-create-user',
            popover: { title: '1. Botón Crear Usuario', description: 'Registra una nueva cuenta de acceso al ERP con su rol y sedes asignadas.', side: 'left', align: 'start' },
        },
        {
            element: '.stats-row',
            popover: { title: '2. Tarjetas de resumen de cuentas', description: 'Muestran de un vistazo el total de usuarios visibles, cuántas cuentas están activas y cuántos administradores hay.', side: 'bottom', align: 'start' },
        },
        {
            element: '.usuarios-panel table thead',
            popover: { title: '3. Columnas de la tabla', description: 'Nombre, Correo electrónico, Rol, Proyectos asignados, Teléfono, Estado (Activo/Inactivo) y Acciones.', side: 'top', align: 'start' },
        },
        {
            element: '.actions-cell a[title="Editar"]',
            popover: { title: '4. Botón Editar cuenta (lápiz)', description: 'Abre la ficha para modificar nombre, rol, estado o sedes asignadas al usuario.', side: 'left', align: 'start' },
        },
        {
            element: '.actions-cell a[title="Gestionar Permisos"]',
            popover: { title: '5. Botón Gestionar Permisos (llave)', description: 'Abre la matriz de permisos por módulo para decidir exactamente qué puede ver, crear, exportar o borrar este usuario.', side: 'left', align: 'start' },
        },
        {
            element: '.actions-cell .toggle-active-btn',
            popover: { title: '6. Botón Activar / Desactivar', description: 'Bloquea o reactiva de inmediato el inicio de sesión de la cuenta sin borrar su historial.', side: 'left', align: 'start' },
        },
        {
            element: '.actions-cell a[title="Ver detalle"]',
            popover: { title: '7. Botón Ver detalle (ojo)', description: 'Entra en el resumen de la cuenta con sus datos de contacto, rol y sedes autorizadas.', side: 'left', align: 'start' },
        },
    ],
    'usuarios-create': [
        {
            element: '#name',
            popover: { title: '1. Nombre y Apellidos', description: 'Nombre completo del usuario.', side: 'bottom', align: 'start' },
        },
        {
            element: '#dni_nie',
            popover: { title: '2. DNI/NIE y Departamento', description: 'Identificación y área organizativa del usuario.', side: 'bottom', align: 'start' },
        },
        {
            element: '#email',
            popover: { title: '3. Correo de acceso y Contraseña', description: 'Credenciales con las que iniciará sesión en el ERP.', side: 'bottom', align: 'start' },
        },
        {
            element: '#role',
            popover: { title: '4. Rol del sistema', description: 'Define el perfil base (Superadmin, Admin, Técnico, Comercial...).', side: 'bottom', align: 'start' },
        },
        {
            element: '#proyectos-container',
            popover: { title: '5. Sedes / Proyectos permitidos', description: 'Marca a qué sedes tendrá acceso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#activo',
            popover: { title: '6. Teléfono, Notas y Estado activo', description: 'Completa el contacto y marca la casilla para permitir el inicio de sesión inmediato.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '7. Registrar usuario', description: 'Crea la cuenta y habilita su acceso según los permisos del rol.', side: 'top', align: 'end' },
        },
    ],
    'usuarios-edit': [
        {
            element: '#name',
            popover: { title: '1. Nombre y Correo', description: 'Actualiza los datos básicos de identidad y acceso.', side: 'bottom', align: 'start' },
        },
        {
            element: '#departamento',
            popover: { title: '2. Departamento, Teléfono y Descripción', description: 'Actualiza los datos de contacto y notas internas.', side: 'bottom', align: 'start' },
        },
        {
            element: '#role',
            popover: { title: '3. Rol y Estado', description: 'Cambia el rol asignado o activa/desactiva la cuenta con esta opción.', side: 'bottom', align: 'start' },
        },
        {
            element: '#proyectos-wrapper',
            popover: { title: '4. Sedes / Proyectos asignados', description: 'Marca o desmarca las casillas de las sedes a las que puede acceder el usuario.', side: 'bottom', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar cambios', description: 'Aplica las modificaciones de forma inmediata.', side: 'top', align: 'end' },
        },
    ],
    'usuarios-show': [
        {
            element: '.card-primary .card-body',
            popover: { title: '1. Panel principal del usuario', description: 'Muestra nombre, correo de acceso, rol asignado, teléfono, departamento, estado de la cuenta y fecha de último acceso.', side: 'top', align: 'start' },
        },
        {
            element: '.card-info',
            popover: { title: '2. Panel de Sedes / Proyectos asignados', description: 'Lista las delegaciones en las que este usuario tiene acceso autorizado (o acceso global si es Super Admin).', side: 'top', align: 'start' },
        },
        {
            element: '.card-primary .card-footer a[href*="edit"]',
            popover: { title: '3. Botón Editar cuenta', description: 'Abre el formulario para cambiar su rol, estado o sedes asignadas.', side: 'top', align: 'start' },
        },
        {
            element: '.card-primary .card-footer a[href*="permissions"]',
            popover: { title: '4. Botón Gestionar Permisos', description: 'Abre directamente la matriz de permisos por módulo de este usuario.', side: 'top', align: 'end' },
        },
    ],
    'usuarios-permissions': [
        {
            element: '#btn-check-all',
            popover: { title: '1. Botón Marcar todo', description: 'Activa de una vez todos los módulos y permisos del usuario.', side: 'bottom', align: 'start' },
        },
        {
            element: '#btn-uncheck-all',
            popover: { title: '2. Botón Desmarcar todo', description: 'Limpia todos los interruptores para asignar permisos desde cero.', side: 'bottom', align: 'start' },
        },
        {
            element: '.master-switch',
            popover: { title: '3. Interruptor principal de cada módulo', description: 'Activa o desactiva el acceso básico de lectura a un módulo completo (Clientes, Albaranes, Inventario, Gráficas, etc.). Si está apagado, bloquea sus opciones hijas.', side: 'left', align: 'start' },
        },
        {
            element: '.sub-permissions',
            popover: { title: '4. Permisos operativos y acciones sensibles', description: 'Marca qué puede hacer dentro del módulo: crear, editar, descargar o exportar. Las opciones en rojo indican acciones de borrado o configuración crítica.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '5. Guardar permisos', description: 'Aplica la configuración personalizada inmediatamente para este usuario.', side: 'top', align: 'end' },
        },
    ],
    'profile-show': [
        {
            element: '.avatar-actions',
            popover: { title: '1. Botón Editar perfil', description: 'Abre el formulario para cambiar tu foto de avatar, teléfono, departamento o descripción.', side: 'bottom', align: 'end' },
        },
        {
            element: '.info-grid',
            popover: { title: '2. Expediente del trabajador', description: 'Muestra tu nombre completo, DNI/NIE, correo electrónico, teléfono, departamento, tipo de personal y sedes asignadas.', side: 'top', align: 'start' },
        },
        {
            element: '.stats-grid',
            popover: { title: '3. Información de cuenta', description: 'Consulta la fecha de alta de tu usuario, última actualización y fecha del último inicio de sesión.', side: 'top', align: 'start' },
        },
    ],
    'profile-edit': [
        {
            element: '#avatar-preview',
            popover: { title: '1. Cambiar imagen de perfil', description: 'Haz clic sobre el avatar o el botón de cámara para seleccionar una nueva foto desde tu equipo.', side: 'bottom', align: 'start' },
        },
        {
            element: '.info-grid',
            popover: { title: '2. Datos editables del perfil', description: 'Actualiza tu teléfono de contacto, departamento y tipo de personal. El rol y las sedes solo los modifica un administrador.', side: 'top', align: 'start' },
        },
        {
            element: 'textarea[name="descripcion"]',
            popover: { title: '3. Observaciones del perfil', description: 'Añade una breve nota o descripción personal opcional visible en tu ficha.', side: 'top', align: 'start' },
        },
        {
            element: 'button[type="submit"]',
            popover: { title: '4. Guardar cambios', description: 'Guarda tu nueva foto y los datos actualizados del perfil.', side: 'bottom', align: 'end' },
        },
    ],
    'qrs-index': [
        {
            element: 'button[data-target="#modalGenerarQr"]',
            popover: { title: '1. Botón Generar Nuevo QR', description: 'Abre la ventana correspondiente (incluye su propia guía ?) para crear un código QR nuevo.', side: 'left', align: 'start' },
        },
        {
            element: 'button[data-target="#modalNuevaCarpeta"]',
            popover: { title: '2. Botón Nueva Carpeta', description: 'Abre la ventana de nueva carpeta (incluye su propia guía ?) para organizar los códigos QR por obra o categoría.', side: 'left', align: 'start' },
        },
        {
            element: '.col-md-3 .card',
            popover: { title: '3. Panel izquierdo: Árbol de carpetas', description: 'Navega por las carpetas de la sede para filtrar los QRs visibles a la derecha o elimina carpetas vacías.', side: 'right', align: 'start' },
        },
        {
            element: '.col-md-9 .card',
            popover: { title: '4. Tarjeta de Código QR', description: 'Muestra la imagen del QR, su título y el enlace o contenido codificado.', side: 'top', align: 'start' },
        },
        {
            element: '.col-md-9 .card .card-footer',
            popover: { title: '5. Botones de cada QR', description: 'De izquierda a derecha: Abrir/Previsualizar enlace, Mover de carpeta, Imprimir/Descargar PNG y Eliminar QR.', side: 'top', align: 'end' },
        },
    ],
    'modal-herramienta-quick-state': [
        {
            element: '#new-state-label',
            popover: { title: '1. Nuevo estado seleccionado', description: 'Confirma el estado operativo o metrológico al que va a pasar el equipo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#quick-state-modal input[name="titulo_evento"]',
            popover: { title: '2. Motivo, días de baja y comprobante', description: 'Indica el motivo, días estimados de baja y adjunta un documento opcional.', side: 'top', align: 'start' },
        },
        {
            element: '#quick-state-modal button[type="submit"]',
            popover: { title: '3. Confirmar cambio de estado', description: 'Actualiza el estado del equipo y guarda el evento automáticamente en su bitácora.', side: 'top', align: 'end' },
        },
    ],
    'modal-herramienta-quick-assign': [
        {
            element: '#assign-equip-name',
            popover: { title: '1. Equipo seleccionado', description: 'Confirma qué equipo o máquina vas a asignar o reasignar.', side: 'bottom', align: 'start' },
        },
        {
            element: '#quick-assign-modal select[name="personal_id"], #quick-assign-modal select',
            popover: { title: '2. Trabajador custodio o Responsable', description: 'Elige el trabajador de la plantilla o indica el responsable externo.', side: 'bottom', align: 'start' },
        },
        {
            element: '#quick-assign-modal button[type="submit"]',
            popover: { title: '3. Guardar asignación', description: 'Actualiza el custodio en la tarjeta y registra el movimiento en el historial.', side: 'top', align: 'end' },
        },
    ],
    'albaranes-preview': [
        {
            element: 'a[href*="valorado=1"]',
            popover: { title: '1. Con valoración', description: 'Muestra el PDF incluyendo los importes económicos imputados a cada bolsa o pedido.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="valorado=0"]',
            popover: { title: '2. Sin valoración (albarán ciego)', description: 'Oculta los importes económicos para entregas en obra o transporte.', side: 'bottom', align: 'start' },
        },
        {
            element: 'a[href*="download"]',
            popover: { title: '3. Descargar PDF', description: 'Descarga el archivo PDF oficial tal y como se visualiza en pantalla.', side: 'bottom', align: 'end' },
        },
    ],
    'document-preview': [
        {
            element: 'a[target="_blank"]',
            popover: { title: '1. Abrir o descargar PDF', description: 'Abre el PDF en una pestaña nueva o descárgalo directamente a tu equipo.', side: 'bottom', align: 'end' },
        },
        {
            element: 'button[onclick="printPreviewPdf()"]',
            popover: { title: '2. Imprimir documento', description: 'Lanza la impresión directa del visor inferior.', side: 'bottom', align: 'end' },
        },
    ],
    'modal-orphan-detail': [
        {
            element: '#orphan-detail-body',
            popover: { title: '1. Atributos y dependencias', description: 'Inspecciona cada campo del registro huérfano y sus relaciones reales antes de tomar una decisión.', side: 'top', align: 'start' },
        },
        {
            element: '#modal-apply-suggestion',
            popover: { title: '2. Aplicar sede sugerida', description: 'Si el sistema detectó una sede probable en esta pantalla, puedes rescatar el registro en un clic.', side: 'top', align: 'end' },
        },
    ],
    'modal-planta-importar': [
        {
            element: '#archivo_csv',
            popover: { title: '1. Seleccionar archivo CSV', description: 'Adjunta la plantilla CSV con el listado de maquinaria para importación masiva en la sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalImportarPlanta button[type="submit"]',
            popover: { title: '2. Importar maquinaria', description: 'Procesa el CSV y crea las fichas en el inventario de planta.', side: 'top', align: 'end' },
        },
    ],
    'modal-herramientas-clase': [
        {
            element: '#nombre_clase',
            popover: { title: '1. Añadir nueva clase', description: 'Escribe el nombre y pulsa el botón para añadirla al desplegable.', side: 'bottom', align: 'start' },
        },
        {
            element: '#lista-clases',
            popover: { title: '2. Clases existentes', description: 'Consulta o elimina clasificaciones que ya no necesites.', side: 'top', align: 'start' },
        },
    ],
    'modal-herramientas-ubicacion': [
        {
            element: '#nombre_ubicacion',
            popover: { title: '1. Añadir nueva ubicación', description: 'Escribe el centro de trabajo o almacén y pulsa el botón Añadir.', side: 'bottom', align: 'start' },
        },
        {
            element: '#lista-ubicaciones',
            popover: { title: '2. Ubicaciones existentes', description: 'Revisa o elimina ubicaciones en desuso.', side: 'top', align: 'start' },
        },
    ],
    'modal-herramienta-evento': [
        {
            element: '#tipo_evento_select',
            popover: { title: '1. Tipo de registro o parte', description: 'Elige el tipo de evento (calibración, mantenimiento, avería, movimiento...) para habilitar campos de próxima fecha si aplica.', side: 'bottom', align: 'start' },
        },
        {
            element: '#event-modal input[type="file"]',
            popover: { title: '2. Adjuntar certificado o comprobante', description: 'Sube opcionalmente un PDF o foto del certificado o parte de trabajo y guarda.', side: 'top', align: 'start' },
        },
    ],
    'modal-planta-manual': [
        {
            element: '#manual-modal input[type="file"]',
            popover: { title: '1. Seleccionar PDF del manual', description: 'Sube el manual técnico oficial; sustituirá al anterior y será visible al escanear el QR de la máquina.', side: 'bottom', align: 'start' },
        },
        {
            element: '#manual-modal button[type="submit"]',
            popover: { title: '2. Subir Manual', description: 'Guarda el PDF y lo vincula al código QR del equipo.', side: 'top', align: 'end' },
        },
    ],
    'modal-proyecto-add-user': [
        {
            element: '#user_id',
            popover: { title: '1. Seleccionar usuario', description: 'Elige el usuario del sistema al que quieres conceder acceso a esta sede.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalAddUser button[type="submit"]',
            popover: { title: '2. Asignar al proyecto', description: 'Concede acceso inmediato a la sede.', side: 'top', align: 'end' },
        },
    ],
    'modal-qr-generar': [
        {
            element: '#modalGenerarQr form',
            popover: { title: '1. Datos del código QR', description: 'Indica título/etiqueta, URL o contenido del QR y la carpeta destino dentro de la sede.', side: 'top', align: 'start' },
        },
        {
            element: '#modalGenerarQr button[type="submit"]',
            popover: { title: '2. Generar y guardar QR', description: 'Crea el código QR listo para imprimir o descargar.', side: 'top', align: 'end' },
        },
    ],
    'modal-qr-carpeta': [
        {
            element: '#modalNuevaCarpeta form',
            popover: { title: '1. Nombre de la carpeta', description: 'Define el nombre de la carpeta para agrupar códigos QR por obra, nave o categoría.', side: 'bottom', align: 'start' },
        },
        {
            element: '#modalNuevaCarpeta button[type="submit"]',
            popover: { title: '2. Crear carpeta', description: 'Añade la carpeta al árbol lateral izquierdo.', side: 'top', align: 'end' },
        },
    ],
};

window.startErpTour = function (tourId) {
    const rawSteps = TOURS[tourId];
    if (!rawSteps || !rawSteps.length) {
        return;
    }

    const isElementVisible = (el) => !!(el && (el.offsetWidth > 0 || el.offsetHeight > 0 || el.getClientRects().length > 0));

    const visibleSteps = rawSteps.filter((step) => {
        if (!step.element) return true;
        const el = document.querySelector(step.element);
        if (!el) return false;
        if (step.tabClick) {
            return !!document.querySelector(step.tabClick);
        }
        return isElementVisible(el);
    });

    if (!visibleSteps.length) {
        return;
    }

    const activateTabIfNeeded = (stepObj) => {
        if (stepObj && stepObj.tabClick) {
            const tabBtn = document.querySelector(stepObj.tabClick);
            if (tabBtn && !tabBtn.classList.contains('is-active') && !tabBtn.classList.contains('active')) {
                tabBtn.click();
            }
        }
    };

    const drv = driver({
        showProgress: true,
        animate: true,
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        doneBtnText: 'Finalizar',
        progressText: 'Paso {{current}} de {{total}}',
        steps: visibleSteps,
        onNextClick: (element, step, options) => {
            const nextIndex = (options?.state?.activeIndex ?? 0) + 1;
            const nextStep = visibleSteps[nextIndex];
            if (nextStep && nextStep.tabClick) {
                activateTabIfNeeded(nextStep);
                setTimeout(() => drv.moveNext(), 55);
                return;
            }
            drv.moveNext();
        },
        onPrevClick: (element, step, options) => {
            const prevIndex = (options?.state?.activeIndex ?? 0) - 1;
            const prevStep = visibleSteps[prevIndex];
            if (prevStep && prevStep.tabClick) {
                activateTabIfNeeded(prevStep);
                setTimeout(() => drv.movePrevious(), 55);
                return;
            }
            drv.movePrevious();
        },
    });

    activateTabIfNeeded(visibleSteps[0]);
    drv.drive();
};

document.addEventListener('click', (event) => {
    const btn = event.target.closest('.js-start-erp-tour');
    if (!btn) return;
    event.preventDefault();
    window.startErpTour(btn.dataset.tour);
});

document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const tourParam = params.get('tour');
    if (tourParam && TOURS[tourParam]) {
        setTimeout(() => window.startErpTour(tourParam), 260);
    }
});
