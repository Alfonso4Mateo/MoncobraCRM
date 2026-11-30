<?php

return [
    'guides' => [
        // 1. CICLO COMERCIAL COMPLETO
        [
            'id' => 'ciclo-comercial',
            'area' => 'Área Comercial',
            'title' => 'Ciclo Comercial Completo (Presupuesto a Albarán)',
            'icon' => 'fas fa-project-diagram',
            'route_name' => 'presupuestos.index',
            'cta' => 'Ir a Presupuestos',
            'tour_id' => 'presupuestos-index',
            'tour_route_name' => 'presupuestos.index',
            'keywords' => 'ciclo comercial flujo presupuesto bolsa pedido albaran facturacion saldo trazabilidad',
            'summary' => 'Entiende de principio a fin cómo se encadenan Presupuestos, Bolsas Globales, Pedidos de Cliente y Albaranes para controlar el consumo económico, los márgenes y la facturación sin perder trazabilidad.',
            'flow' => [
                ['label' => '1. Presupuesto', 'sub' => 'Oferta económica'],
                ['label' => '2A. Bolsa Global', 'sub' => 'Tope abierto'],
                ['label' => '2B. Pedido Cliente', 'sub' => 'Líneas cerradas'],
                ['label' => '3. Albarán', 'sub' => 'Imputación y PDF'],
            ],
            'steps' => [
                [
                    'title' => 'Verifica la sede activa y da de alta o revisa el Cliente',
                    'detail' => 'Comprueba en la barra superior que estás trabajando en la sede correcta. Antes de ofertar, asegúrate de que el cliente existe en la ficha de Clientes con su CIF/NIF, dirección fiscal y contactos.',
                    'tip' => 'Los presupuestos, bolsas, pedidos y albaranes quedan aislados por sede y vinculados al cliente titular.',
                ],
                [
                    'title' => 'Crea el Presupuesto y completa su cabecera',
                    'detail' => 'En Presupuestos pulsa Nuevo Presupuesto, elige el cliente, comprueba el número propuesto por el correlativo de la sede, ajusta la fecha, validez y título descriptivo. Si necesitas portada corporativa o memoria técnica inicial, activa las opciones correspondientes.',
                ],
                [
                    'title' => 'Añade las partidas económicas del Presupuesto',
                    'detail' => 'Introduce cada línea indicando Descripción, Cantidad, Medida, Precio unitario y Margen %. El sistema calcula automáticamente el subtotal y el total general. Guarda el presupuesto para poder generar su PDF o crear revisiones posteriores.',
                ],
                [
                    'title' => 'Decide la vía de ejecución: Bolsa Global o Pedido de Cliente',
                    'detail' => 'Cuando el cliente aprueba el trabajo, elige el modelo según cómo vayas a certificar: usa Bolsa Global si tienes un importe tope abierto que irás consumiendo con trabajos varios; usa Pedido de Cliente si necesitas controlar cantidades e importes exactos línea por línea.',
                    'tip' => 'Ambos caminos pueden convivir para un mismo cliente e incluso imputarse juntos en un mismo albarán.',
                ],
                [
                    'title' => 'Crea la Bolsa Global (si trabajas por bolsa de horas/importe)',
                    'detail' => 'En Bolsas pulsa Nueva Bolsa, selecciona el cliente, vincula opcionalmente el presupuesto de referencia, indica número, tipo de bolsa, fecha y el Tope económico (€). La bolsa nace con el 100 % de saldo disponible.',
                ],
                [
                    'title' => 'Crea el Pedido de Cliente (si trabajas por pedido cerrado)',
                    'detail' => 'En Pedidos de Cliente pulsa Nuevo Pedido. Puedes seleccionar un presupuesto origen para cargar automáticamente cliente y partidas, o rellenar cabecera y líneas manualmente. Guarda el pedido para dejarlo listo para certificar.',
                ],
                [
                    'title' => 'Emite el Albarán e imputa los importes a Bolsa y/o Pedido',
                    'detail' => 'Al ejecutar el trabajo, entra en Albaranes > Nuevo Albarán, elige el cliente y el sistema cargará sus bolsas con saldo y pedidos pendientes. Añade las filas de imputación a Bolsa o Pedido, ajusta o añade las líneas a facturar vinculadas a su origen y comprueba que el Pendiente de asignar quede en 0,00 €.',
                ],
                [
                    'title' => 'Controla estados, saldos y genera el PDF final',
                    'detail' => 'Según el estado del albarán (Pendiente, Comprometido o Facturado), las bolsas y pedidos actualizan su saldo consumido y disponible en tiempo real. Desde la ficha del albarán puedes imprimir o descargar el PDF limpio para el cliente.',
                ],
            ],
            'rules' => [
                'El importe imputado en un albarán debe cuadrar exactamente con su Importe Total (Pendiente de asignar = 0,00 €).',
                'No puedes eliminar un presupuesto, bolsa o pedido si ya tiene albaranes imputados; primero debes desvincular o ajustar los albaranes.',
                'El PDF del albarán muestra únicamente las líneas de trabajo y totales para el cliente, ocultando el origen interno de bolsa o pedido.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo imputar parte de un albarán a una Bolsa y otra parte a un Pedido?',
                    'a' => 'Sí. En la pantalla de creación o edición de albaranes puedes combinar filas de Imputar a Bolsa Global y filas de Imputar a Pedido de Cliente siempre que cada línea quede vinculada a su origen y el cuadre total llegue a 0,00 €.',
                ],
                [
                    'q' => '¿Qué diferencia hay entre Pendiente, Comprometido y Facturado en una Bolsa?',
                    'a' => 'Pendiente y Comprometido reservan saldo de la bolsa para que no se gaste dos veces antes de cerrar la factura, mientras que Facturado refleja lo ya cerrado definitivamente. Los tres restan del Saldo Disponible real.',
                ],
            ],
        ],

        // 2. CLIENTES
        [
            'id' => 'clientes',
            'area' => 'Área Comercial',
            'title' => 'Clientes y Contactos',
            'icon' => 'fas fa-building',
            'route_name' => 'clientes.index',
            'cta' => 'Ir a Clientes',
            'tour_id' => 'clientes-index',
            'tour_route_name' => 'clientes.index',
            'keywords' => 'clientes cif nif fiscal direccion contactos correo telefono historial',
            'summary' => 'Gestiona la cartera de clientes industriales de la sede: alta de fichas fiscales completas, directorio de personas de contacto, búsqueda rápida y consulta del historial comercial vinculado.',
            'flow' => [
                ['label' => '1. Buscar o Crear', 'sub' => 'Evita duplicados'],
                ['label' => '2. Datos Fiscales', 'sub' => 'CIF, razón y dirección'],
                ['label' => '3. Contactos', 'sub' => 'Solicitantes / obra'],
                ['label' => '4. Historial 360°', 'sub' => 'Presupuestos y albaranes'],
            ],
            'steps' => [
                [
                    'title' => 'Comprueba en el listado si el cliente ya existe',
                    'detail' => 'Accede a Clientes y utiliza el buscador superior para filtrar por nombre comercial, razón social, CIF/NIF o localidad antes de dar un alta nueva.',
                ],
                [
                    'title' => 'Pulsa Nuevo Cliente para abrir el formulario de alta',
                    'detail' => 'Haz clic en Nuevo Cliente en la cabecera del listado para abrir la ficha de creación.',
                ],
                [
                    'title' => 'Completa los datos identificativos y fiscales',
                    'detail' => 'Rellena el Nombre / Razón social, CIF/NIF, teléfono principal, correo electrónico y web si aplica. Estos datos aparecerán automáticamente en las cabeceras de Presupuestos y Albaranes.',
                ],
                [
                    'title' => 'Introduce la dirección completa de facturación',
                    'detail' => 'Indica dirección postal, código postal, población, provincia y país para que los documentos PDF salgan completos y sin campos vacíos.',
                ],
                [
                    'title' => 'Añade personas de contacto y observaciones',
                    'detail' => 'Registra los contactos habituales (nombre, cargo, teléfono y email) para poder seleccionarlos rápidamente como solicitantes o destinatarios al emitir presupuestos.',
                ],
                [
                    'title' => 'Guarda y revisa la ficha 360° del cliente',
                    'detail' => 'Tras guardar, entra en Ver ficha para consultar desde un único lugar todos sus presupuestos, bolsas activas, pedidos pendientes y albaranes emitidos, o editar sus datos en cualquier momento.',
                ],
            ],
            'rules' => [
                'Mantén siempre actualizado el CIF/NIF y la dirección fiscal para evitar errores en la emisión de PDFs.',
                'No se recomienda eliminar clientes que ya tengan presupuestos, bolsas, pedidos o albaranes asociados.',
            ],
            'faqs' => [
                [
                    'q' => '¿Dónde aparecen los contactos que guardo en un cliente?',
                    'a' => 'En la ficha del cliente y como apoyo al seleccionar solicitante o destinatario dentro del módulo de Presupuestos.',
                ],
            ],
        ],

        // 3. PRESUPUESTOS
        [
            'id' => 'presupuestos',
            'area' => 'Área Comercial',
            'title' => 'Presupuestos y Centros de Coste',
            'icon' => 'fas fa-file-invoice-dollar',
            'route_name' => 'presupuestos.index',
            'cta' => 'Ir a Presupuestos',
            'tour_id' => 'presupuestos-create',
            'tour_route_name' => 'presupuestos.create',
            'keywords' => 'presupuestos oferta partida margen cc centro coste portada correlativo pdf revisiones',
            'summary' => 'Prepara ofertas económicas con partidas detalladas, cálculo automático de márgenes, Centros de Coste (CC), portada opcional y generación directa de PDF profesional.',
            'flow' => [
                ['label' => '1. Cabecera y CC', 'sub' => 'Cliente, nº y título'],
                ['label' => '2. Portada / Memoria', 'sub' => 'Opcionales para PDF'],
                ['label' => '3. Partidas y Margen', 'sub' => 'Coste + % margen'],
                ['label' => '4. PDF y Conversión', 'sub' => 'Bolsa o Pedido'],
            ],
            'steps' => [
                [
                    'title' => 'Selecciona el Cliente destinatario',
                    'detail' => 'En Presupuestos > Nuevo Presupuesto, elige el cliente industrial al que va dirigida la oferta económica.',
                ],
                [
                    'title' => 'Revisa el Número de Presupuesto y la Fecha',
                    'detail' => 'El número se propone automáticamente según el correlativo configurado para la sede activa (puedes ajustarlo en Configurar Correlativo si necesitas cambiar la serie). Ajusta fecha y días de validez si corresponde.',
                ],
                [
                    'title' => 'Escribe un Título descriptivo claro',
                    'detail' => 'Resume el alcance del trabajo. Si activas la portada, este título aparecerá destacado en la primera página del documento PDF.',
                ],
                [
                    'title' => 'Activa la Portada corporativa (opcional)',
                    'detail' => 'Pulsa el interruptor de Generar portada si deseas que el PDF incluya una primera página de presentación formal antes del desglose económico.',
                ],
                [
                    'title' => 'Asigna el Centro de Coste (CC) y los contactos',
                    'detail' => 'Selecciona un Centro de Coste frecuente desde el desplegable o escríbelo manualmente, e indica solicitante, destinatario y exclusiones si procede. Puedes gestionar el catálogo de CCs en Centros de Coste.',
                ],
                [
                    'title' => 'Activa y redacta la Descripción general (opcional)',
                    'detail' => 'Si el trabajo requiere una memoria técnica o aclaraciones previas a las líneas económicas, activa el interruptor de Descripción general e introduce el texto.',
                ],
                [
                    'title' => 'Rellena los campos de cada nueva partida',
                    'detail' => 'En el bloque de partidas indica Descripción, Cantidad, Medida (ud, h, m, kg...), Precio unitario y Margen %. El sistema calculará el importe resultante con el margen aplicado.',
                ],
                [
                    'title' => 'Pulsa Agregar línea para incorporarla a la tabla',
                    'detail' => 'Cada partida añadida pasa a la tabla inferior, donde puedes revisar importes, corregir valores o eliminar filas antes de guardar.',
                ],
                [
                    'title' => 'Verifica el Resumen económico y Guarda el Presupuesto',
                    'detail' => 'Comprueba el subtotal y el total calculado automáticamente al pie. Pulsa Guardar Presupuesto para registrarlo.',
                ],
                [
                    'title' => 'Emite el PDF, cambia su estado o conviértelo',
                    'detail' => 'Desde el listado o la ficha del presupuesto puedes descargar/imprimir el PDF, cambiar su estado (Borrador, Enviado, Aceptado, Rechazado), crear una nueva revisión o usarlo como origen para una Bolsa Global o un Pedido de Cliente.',
                ],
            ],
            'rules' => [
                'La numeración correlativa es independiente por sede y se actualiza automáticamente al guardar cada presupuesto.',
                'Puedes editar un presupuesto mientras no necesites congelar su histórico; para nuevas versiones ante cambios del cliente, utiliza las revisiones.',
            ],
            'faqs' => [
                [
                    'q' => '¿Cómo añado nuevos Centros de Coste frecuentes?',
                    'a' => 'Desde la pantalla principal de Presupuestos entra en Centros de Coste para dar de alta códigos y descripciones habituales y tenerlos disponibles en el selector rápido.',
                ],
                [
                    'q' => '¿Cómo reinicio o ajusto el número de serie de los presupuestos?',
                    'a' => 'Usa la opción Configurar Correlativo en el módulo de Presupuestos para definir prefijo, año y siguiente número disponible.',
                ],
            ],
        ],

        // 4. BOLSAS DE PRESUPUESTO
        [
            'id' => 'bolsas',
            'area' => 'Área Comercial',
            'title' => 'Bolsas Globales de Presupuesto',
            'icon' => 'fas fa-wallet',
            'route_name' => 'bolsas.index',
            'cta' => 'Ir a Bolsas',
            'tour_id' => 'bolsas-index',
            'tour_route_name' => 'bolsas.index',
            'keywords' => 'bolsa global saldo tope economico rosco disponible pendiente comprometido facturado',
            'summary' => 'Controla contratos marco o bolsas económicas con un tope máximo (€) que se va consumiendo progresivamente mediante albaranes, mostrando en tiempo real lo pendiente, comprometido, facturado y disponible.',
            'flow' => [
                ['label' => '1. Crear Bolsa', 'sub' => 'Cliente + Tope €'],
                ['label' => '2. Imputar Albaranes', 'sub' => 'Descuenta saldo'],
                ['label' => '3. Control Visual', 'sub' => 'Rosco y 5 KPIs'],
            ],
            'steps' => [
                [
                    'title' => 'Accede a Bolsas y pulsa Nueva Bolsa',
                    'detail' => 'En el listado principal verás las tarjetas con el rosco de consumo de cada bolsa activa y el buscador por cliente, número, presupuesto origen o tipo.',
                ],
                [
                    'title' => 'Selecciona el Cliente titular de la bolsa',
                    'detail' => 'En el formulario de creación, elige el cliente al que pertenece el fondo económico.',
                ],
                [
                    'title' => 'Vincula el Presupuesto asociado (si existe)',
                    'detail' => 'Selecciona el presupuesto de referencia del que nace la bolsa para mantener trazabilidad comercial.',
                ],
                [
                    'title' => 'Define Nº de Bolsa, Tipo y Fecha',
                    'detail' => 'Indica el número identificador de la bolsa, el tipo (ej. Mantenimiento, Horas, Obra) y la fecha de apertura.',
                ],
                [
                    'title' => 'Establece el Tope económico (€) y guarda',
                    'detail' => 'Introduce el importe máximo disponible para consumir y pulsa Crear Bolsa. Quedará inmediatamente disponible al crear albaranes para ese cliente.',
                ],
                [
                    'title' => 'Supervisa el consumo desde Ver detalle',
                    'detail' => 'En la ficha de la bolsa verás 5 tarjetas KPI (Tope, Pendiente, Comprometido, Facturado y Saldo Disponible), el rosco porcentual y la tabla de todos los albaranes imputados con acceso a su PDF o desvinculación.',
                ],
                [
                    'title' => 'Amplía o ajusta el tope cuando sea necesario',
                    'detail' => 'Desde Editar puedes modificar el tope económico siempre que el nuevo importe sea igual o superior a la suma ya imputada en albaranes.',
                ],
            ],
            'rules' => [
                'No se puede fijar un tope inferior al importe ya consumido por albaranes imputados.',
                'No se puede eliminar una bolsa mientras tenga albaranes vinculados; primero debes desvincularlos desde el albarán o la ficha de la bolsa.',
            ],
            'faqs' => [
                [
                    'q' => '¿Por qué una bolsa no aparece al crear un albarán?',
                    'a' => 'Solo se muestran las bolsas del cliente seleccionado que aún tengan Saldo Disponible mayor que 0,00 €.',
                ],
            ],
        ],

        // 5. PEDIDOS DE CLIENTES
        [
            'id' => 'pedidos',
            'area' => 'Área Comercial',
            'title' => 'Pedidos de Clientes',
            'icon' => 'fas fa-shopping-cart',
            'route_name' => 'pedidos-clientes.index',
            'cta' => 'Ir a Pedidos',
            'tour_id' => 'pedidos-clientes-index',
            'tour_route_name' => 'pedidos-clientes.index',
            'keywords' => 'pedidos cliente orden compra lineas desglose saldo pendiente facturar documento pdf',
            'summary' => 'Registra órdenes de compra o pedidos cerrados de clientes, ya sea importando partidas desde un presupuesto o creándolos manualmente, y controla qué líneas y cantidades quedan pendientes de certificar en albaranes.',
            'flow' => [
                ['label' => '1. Origen / Cabecera', 'sub' => 'Desde presupuesto o manual'],
                ['label' => '2. Líneas Económicas', 'sub' => 'Cantidad, precio y margen'],
                ['label' => '3. Albaranes Parciales', 'sub' => 'Consumo línea a línea'],
            ],
            'steps' => [
                [
                    'title' => 'Revisa el listado y las tarjetas de resumen',
                    'detail' => 'En Pedidos de Clientes verás el total de pedidos, los que están pendientes/en curso y el importe pendiente de facturar, junto con filtros por número, referencia interna, cliente, presupuesto, fechas o estado.',
                ],
                [
                    'title' => 'Pulsa Nuevo Pedido y elige si parte de un Presupuesto',
                    'detail' => 'Si seleccionas un Presupuesto origen, el sistema carga automáticamente el cliente y todas sus partidas para ahorrarte volver a teclearlas. Si no, rellena los datos directamente.',
                ],
                [
                    'title' => 'Completa Cliente, Nº de Pedido, Referencia, Fecha y CC',
                    'detail' => 'Indica el cliente, el número oficial de pedido del cliente, tu referencia interna manual si aplica, la fecha y el Centro de Coste.',
                ],
                [
                    'title' => 'Añade o ajusta las líneas del pedido',
                    'detail' => 'Usa el constructor de líneas (Descripción, Cantidad, Medida, Precio unitario y Margen %) para añadir partidas. Verifica el resumen económico y cualquier aviso de tope de bolsa antes de pulsar Guardar Pedido.',
                ],
                [
                    'title' => 'Consulta líneas, adjunta documentos o edita descripciones',
                    'detail' => 'Desde los botones de cada fila en el listado puedes abrir el visor del documento PDF adjunto, revisar el desglose de líneas, corregir la descripción de una línea sin alterar precios, editar el pedido o cambiar su estado.',
                ],
                [
                    'title' => 'Controla los albaranes vinculados y el saldo por línea',
                    'detail' => 'Entra en la vista de Albaranes del pedido para ver el consumo línea a línea (cantidad/importe inicial, consumido y pendiente) y la tabla de albaranes ya imputados, o lanza un nuevo albarán directo si queda saldo.',
                ],
            ],
            'rules' => [
                'Al editar las líneas de un pedido, el sistema recalcula en tiempo real el importe total y lo pendiente de facturar.',
                'Un pedido con albaranes vinculados no puede eliminarse directamente para proteger el historial de facturación.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo facturar un pedido en varios albaranes parciales?',
                    'a' => 'Sí. Al crear cada albarán e imputar ese pedido, el sistema carga sus líneas para que indiques exactamente cuántas unidades o importe certificas en esa entrega.',
                ],
            ],
        ],

        // 6. ALBARANES
        [
            'id' => 'albaranes',
            'area' => 'Área Comercial',
            'title' => 'Albaranes, Líneas e Imputación',
            'icon' => 'fas fa-truck-loading',
            'route_name' => 'albaranes.index',
            'cta' => 'Ir a Albaranes',
            'tour_id' => 'albaranes-create',
            'tour_route_name' => 'albaranes.create',
            'keywords' => 'albaranes imputacion bolsa pedido lineas facturar margen total cuadre pdf origen',
            'summary' => 'Emite albaranes seleccionando líneas de pedidos o añadiendo partidas vinculadas a bolsas, ajusta unidades, margen y total, cuadra exactamente la imputación y genera el PDF limpio para el cliente.',
            'flow' => [
                ['label' => '1. Cliente y Cabecera', 'sub' => 'Nº, fecha, estado y CC'],
                ['label' => '2. Bolsas / Pedidos', 'sub' => 'Carga automática de líneas'],
                ['label' => '3. Líneas a Facturar', 'sub' => 'Unidades, margen y origen'],
                ['label' => '4. Cuadre 0,00 € y PDF', 'sub' => 'Guardar e imprimir'],
            ],
            'steps' => [
                [
                    'title' => 'Selecciona el Cliente del albarán',
                    'detail' => 'En Albaranes > Nuevo Albarán, al elegir el cliente el sistema carga automáticamente sus Bolsas Globales con saldo disponible y sus Pedidos de Cliente pendientes de facturar.',
                ],
                [
                    'title' => 'Comprueba el Nº de Albarán, Fecha y Estado inicial',
                    'detail' => 'El número se propone automáticamente según el correlativo de la sede (ajustable manualmente si es necesario). Indica la fecha oficial de emisión y el estado inicial (Pendiente, Comprometido o Facturado).',
                ],
                [
                    'title' => 'Asigna el Centro de Coste (CC) y referencia opcional',
                    'detail' => 'Introduce o elige el Centro de Coste desde el selector rápido, e indica opcionalmente el nº de pedido del cliente o un título breve.',
                ],
                [
                    'title' => 'Imputa a Bolsa Global (si aplica)',
                    'detail' => 'Pulsa para añadir una fila de imputación a Bolsa Global, selecciona la bolsa e indica el importe. Desde la propia fila de la bolsa puedes pulsar Añadir línea para detallar conceptos con cargo a esa bolsa.',
                ],
                [
                    'title' => 'Imputa a Pedido de Cliente (si aplica)',
                    'detail' => 'Pulsa para añadir una fila de Pedido de Cliente y selecciona el pedido: sus líneas se cargarán automáticamente en el panel inferior para que decidas qué unidades e importe certificas en este albarán.',
                ],
                [
                    'title' => 'Configura las Líneas a Facturar y su vinculación de origen',
                    'detail' => 'En el panel de líneas ajusta nombre, medida, unidades, precio unitario, margen (%) y total de cada concepto. Si agregas una nueva línea, indica a cuál de las bolsas o pedidos seleccionados queda vinculada para que ninguna línea quede sin origen.',
                    'tip' => 'El Importe Total (€) del albarán se actualiza automáticamente al sumar las líneas configuradas.',
                ],
                [
                    'title' => 'Verifica el Cuadre Económico en tiempo real',
                    'detail' => 'Comprueba el bloque de estado: muestra el Total Imputado y el Pendiente de asignar, avisando si alguna bolsa o pedido supera su saldo disponible.',
                ],
                [
                    'title' => 'Pulsa Guardar Albarán e Imputar',
                    'detail' => 'El botón se habilita cuando el Pendiente de asignar es 0,00 €. Al guardar, descuenta los saldos de las bolsas y pedidos correspondientes.',
                ],
                [
                    'title' => 'Revisa la vista de detalles y descarga el PDF',
                    'detail' => 'En la vista de detalles del albarán verás cada línea junto con el pedido o bolsa de origen para tu control interno. Al abrir o descargar el PDF, el documento muestra únicamente las líneas y totales limpios para el cliente (sin columnas internas de origen).',
                ],
            ],
            'rules' => [
                'El botón de guardar permanece bloqueado hasta que el cuadre económico llegue exactamente a 0,00 € pendientes de asignar.',
                'Cada línea añadida manualmente en un albarán con bolsas/pedidos seleccionados debe quedar vinculada a uno de esos orígenes.',
                'El origen (bolsa o pedido) es visible en la pantalla de detalles interna, pero nunca se imprime en el PDF del albarán.',
            ],
            'faqs' => [
                [
                    'q' => '¿Por qué no puedo guardar el albarán?',
                    'a' => 'Revisa el cuadro de Cuadre Económico: el Total del Albarán debe coincidir exactamente con la suma imputada a Bolsas y/o Pedidos (Pendiente de asignar = 0,00 €).',
                ],
                [
                    'q' => '¿Puedo editar un albarán después de crearlo?',
                    'a' => 'Sí, desde el listado de albaranes puedes entrar en Editar para ajustar cabecera, líneas, importes o imputaciones; al guardar se recalculan los saldos.',
                ],
            ],
        ],

        // 7. INVENTARIO Y MOVIMIENTOS
        [
            'id' => 'inventario',
            'area' => 'Almacén e Inventario',
            'title' => 'Inventario, Entradas, Salidas y Traslados',
            'icon' => 'fas fa-boxes',
            'route_name' => 'inventario.index',
            'cta' => 'Ir a Inventario',
            'tour_id' => 'inventario-movimientos',
            'tour_route_name' => 'inventario.index',
            'keywords' => 'inventario stock almacen entrada salida traslado epi tallas variantes kardex csv historial',
            'summary' => 'Controla el catálogo de artículos y sus variantes (tallas/modelos), registra entradas de proveedor, salidas a trabajadores con generación de acta EPI, traslados entre almacenes e informes CSV.',
            'flow' => [
                ['label' => '1. Nuevo Producto', 'sub' => 'SKU, variantes y mínimo'],
                ['label' => '2. Entrada', 'sub' => 'Suma stock al almacén'],
                ['label' => '3. Salida / Traslado', 'sub' => 'OT, EPI o movimiento'],
                ['label' => '4. Auditoría e Informes', 'sub' => 'Historial y CSV'],
            ],
            'steps' => [
                [
                    'title' => 'Consulta las tarjetas de resumen y busca referencias',
                    'detail' => 'En Inventario verás el total de referencias, alertas de stock bajo/crítico y almacenes operativos. Usa el buscador por código o descripción y los filtros por Clase o Almacén para localizar cualquier artículo.',
                ],
                [
                    'title' => 'Crea un Nuevo Producto en el catálogo',
                    'detail' => 'Pulsa Nuevo producto para dar de alta la ficha maestra: código/SKU, nombre, descripción, clase, stock mínimo de alerta y si lleva variantes (tallas, modelos o formatos).',
                ],
                [
                    'title' => 'Consulta o desglosa Variantes desde la tabla',
                    'detail' => 'En la tabla principal puedes pulsar Ver variantes para inspeccionar el stock por talla o modelo, o usar los botones de fila para Ver ficha o Editar el artículo.',
                ],
                [
                    'title' => 'Registra una Entrada de stock',
                    'detail' => 'Pulsa Nueva entrada, elige el almacén destino, indica el nº de albarán del proveedor y observaciones, busca el artículo o variante, indica la cantidad y pulsa Añadir para sumarlo a la tabla. Confirma la entrada para actualizar el stock.',
                ],
                [
                    'title' => 'Registra una Salida de material o entrega de EPI',
                    'detail' => 'Pulsa Nueva salida, elige el almacén origen y el trabajador receptor (el sistema mostrará sus tallas registradas para evitar errores en EPIs). Indica opcionalmente OT y referencia, añade las líneas comprobando el stock disponible y confirma la salida.',
                    'tip' => 'Si entregas EPIs vinculados a un trabajador, el sistema genera automáticamente el registro/acta de entrega correspondiente.',
                ],
                [
                    'title' => 'Realiza un Traslado entre almacenes',
                    'detail' => 'Pulsa Trasladar entre almacenes, selecciona Almacén Origen y Almacén Destino dentro de la misma sede, documenta la referencia, añade únicamente artículos con stock disponible en origen y confirma el traspaso.',
                ],
                [
                    'title' => 'Audita movimientos y descarga Informes CSV',
                    'detail' => 'Usa Historial / Acciones de almacén para auditar cada movimiento con usuario, fecha y documento, o entra en Centro de Informes CSV para exportar listados filtrados de stock, entradas, salidas y traslados.',
                ],
            ],
            'rules' => [
                'Los traslados entre almacenes mueven existencias de una ubicación a otra sin alterar el stock global de la sede.',
                'No es posible registrar una salida o traslado por encima del stock disponible en el almacén origen.',
            ],
            'faqs' => [
                [
                    'q' => '¿Cómo sé qué talla usa un trabajador antes de darle un EPI?',
                    'a' => 'Al seleccionar al trabajador en Nueva salida, la pantalla muestra automáticamente sus tallas registradas en su ficha de Personal.',
                ],
            ],
        ],

        // 8. ALMACENES Y CLASES
        [
            'id' => 'almacenes-clases',
            'area' => 'Almacén e Inventario',
            'title' => 'Almacenes y Clases de Inventario',
            'icon' => 'fas fa-warehouse',
            'route_name' => 'almacenes.index',
            'cta' => 'Ir a Almacenes',
            'tour_id' => 'almacenes-index',
            'tour_route_name' => 'almacenes.index',
            'keywords' => 'almacenes clases inventario ubicaciones categorias catalogo sede',
            'summary' => 'Configura los almacenes físicos o furgonetas de la sede y organiza las clases o categorías del catálogo (EPIs, Consumibles, Tornillería, etc.) para ordenar el inventario.',
            'flow' => [
                ['label' => '1. Clases', 'sub' => 'Categorías del catálogo'],
                ['label' => '2. Almacenes', 'sub' => 'Ubicaciones de la sede'],
                ['label' => '3. Uso en Stock', 'sub' => 'Filtros y movimientos'],
            ],
            'steps' => [
                [
                    'title' => 'Abre la gestión de Almacenes desde Inventario o el menú',
                    'detail' => 'Consulta los almacenes creados en la sede activa, su código, ubicación y estado operativo.',
                ],
                [
                    'title' => 'Crea o edita un Almacén',
                    'detail' => 'Pulsa Nuevo Almacén (o usa el acceso rápido desde Inventario), indica nombre, código/referencia y descripción o dirección física, y guarda para habilitarlo en entradas, salidas y traslados.',
                ],
                [
                    'title' => 'Gestiona las Clases de Inventario',
                    'detail' => 'Accede a Clases de Inventario para crear o editar categorías (por ejemplo: EPI, Consumibles, Material Eléctrico, Herramienta Manual) que permitirán filtrar rápidamente todo el catálogo.',
                ],
            ],
            'rules' => [
                'Cada almacén pertenece a la sede activa en la que se crea.',
                'Antes de eliminar un almacén o clase, comprueba que no tenga artículos o stock activo asociado.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo crear una clase o almacén nuevo sin salir del alta de inventario?',
                    'a' => 'Sí, tanto en el menú principal de Inventario como en los selectores rápidos dispones de accesos directos para crear clases y almacenes al vuelo.',
                ],
            ],
        ],

        // 9. DOCUMENTOS
        [
            'id' => 'documentos',
            'area' => 'Documentos y QRs',
            'title' => 'Gestión Documental y Visor PDF',
            'icon' => 'fas fa-folder-open',
            'route_name' => 'documentos.index',
            'cta' => 'Ir a Documentos',
            'tour_id' => 'documentos-index',
            'tour_route_name' => 'documentos.index',
            'keywords' => 'documentos pdf certificados prl subir archivo descargar imprimir visor',
            'summary' => 'Centraliza procedimientos, certificados, normativas y archivos corporativos de la sede con clasificación por tipo, búsqueda instantánea, visor integrado, impresión directa y descarga.',
            'flow' => [
                ['label' => '1. Cargar Archivo', 'sub' => 'Título, tipo y PDF'],
                ['label' => '2. Filtrar / Buscar', 'sub' => 'Por título o categoría'],
                ['label' => '3. Previsualizar / Imprimir', 'sub' => 'Visor sin salir'],
            ],
            'steps' => [
                [
                    'title' => 'Explora y filtra el repositorio documental',
                    'detail' => 'En Documentos utiliza el buscador y los filtros por categoría o tipo para localizar rápidamente cualquier archivo disponible en la sede.',
                ],
                [
                    'title' => 'Pulsa Cargar Documento para subir un archivo nuevo',
                    'detail' => 'Abre el formulario de carga, introduce el título descriptivo, selecciona el tipo/categoría documental y las notas o visibilidad correspondiente.',
                ],
                [
                    'title' => 'Adjunta el archivo y guarda',
                    'detail' => 'Selecciona el PDF o documento desde tu equipo y confirma la subida para publicarlo en el repositorio.',
                ],
                [
                    'title' => 'Previsualiza, imprime o descarga desde el visor',
                    'detail' => 'Pulsa Previsualizar para abrir el visor integrado (con botones directos para abrir en pestaña nueva, descargar o imprimir), o usa el botón de descarga directa y eliminación si tienes permiso.',
                ],
            ],
            'rules' => [
                'Usa nombres claros y descriptivos en el título para que todo el equipo encuentre el documento con el buscador.',
                'La subida y eliminación de documentos está restringida a usuarios con permiso de gestión documental.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo imprimir un documento directamente sin descargarlo?',
                    'a' => 'Sí, al abrir la previsualización dispones de un botón de Imprimir documento integrado en el visor.',
                ],
            ],
        ],

        // 10. CÓDIGOS QR
        [
            'id' => 'qrs',
            'area' => 'Documentos y QRs',
            'title' => 'Generador de Códigos QR y Carpetas',
            'icon' => 'fas fa-qrcode',
            'route_name' => 'herramientas.qrs.index',
            'cta' => 'Ir a QRs',
            'tour_id' => 'qrs-index',
            'tour_route_name' => 'herramientas.qrs.index',
            'keywords' => 'qr codigo carpeta enlace etiqueta imprimir descargar sede',
            'summary' => 'Organiza códigos QR en carpetas por obra, nave o categoría, genera nuevos códigos apuntando a enlaces o documentación y descárgalos listos para imprimir y pegar en campo.',
            'flow' => [
                ['label' => '1. Crear Carpeta', 'sub' => 'Árbol lateral'],
                ['label' => '2. Generar QR', 'sub' => 'Título, URL y carpeta'],
                ['label' => '3. Descargar / Imprimir', 'sub' => 'Etiqueta en campo'],
            ],
            'steps' => [
                [
                    'title' => 'Organiza el árbol lateral creando Carpetas',
                    'detail' => 'En el panel izquierdo pulsa Nueva Carpeta, escribe el nombre (por obra, nave, cliente o categoría) y créala para mantener ordenados tus QRs.',
                ],
                [
                    'title' => 'Pulsa Generar QR para crear un código nuevo',
                    'detail' => 'Indica el título o etiqueta identificativa, pega la URL o contenido al que debe apuntar el código QR y selecciona la carpeta destino dentro de la sede.',
                ],
                [
                    'title' => 'Descarga, imprime o gestiona los QRs existentes',
                    'detail' => 'Al seleccionar una carpeta verás sus tarjetas QR: desde cada una puedes ampliar, descargar la imagen del código para imprimir etiquetas o eliminar los que queden en desuso.',
                ],
            ],
            'rules' => [
                'Los códigos QR de Calibrables y Maquinaria de Planta también se generan automáticamente desde la ficha de cada equipo.',
                'Verifica que el enlace de destino sea accesible antes de imprimir etiquetas definitivas.',
            ],
            'faqs' => [
                [
                    'q' => '¿Para qué sirven las carpetas laterales?',
                    'a' => 'Permiten agrupar los QRs por zona, obra o tipo de documento para localizarlos rápido cuando hay decenas de códigos generados.',
                ],
            ],
        ],

        // 11. PERSONAL, PUESTOS Y PRL
        [
            'id' => 'personal-prl',
            'area' => 'RRHH y PRL',
            'title' => 'Personal, Tallas, EPIs y Puestos',
            'icon' => 'fas fa-users',
            'route_name' => 'personal.index',
            'cta' => 'Ir a Personal',
            'tour_id' => 'personal-index',
            'tour_route_name' => 'personal.index',
            'keywords' => 'personal trabajador plantilla tallas epi puesto prl departamento pdf entrega',
            'summary' => 'Administra el directorio de trabajadores, asigna departamentos y cursos en bloque, registra sus tallas de vestuario/EPI, configura puestos de trabajo con sus requisitos y genera actas PDF oficiales.',
            'flow' => [
                ['label' => '1. Ficha Personal', 'sub' => 'Datos, estado y depto'],
                ['label' => '2. Tallas y Puestos', 'sub' => 'Requisitos PRL y ropa'],
                ['label' => '3. Entregas EPI', 'sub' => 'Vinculado a almacén'],
                ['label' => '4. Auditoría / PDF', 'sub' => 'Actas oficiales'],
            ],
            'steps' => [
                [
                    'title' => 'Filtra el directorio de Personal y revisa su estado',
                    'detail' => 'En Personal busca por nombre/DNI, filtra por departamento o estado (activo/baja) y consulta de un vistazo quién tiene cursos pendientes o puestos asignados.',
                ],
                [
                    'title' => 'Usa acciones masivas cuando incorpores o actualices grupos',
                    'detail' => 'Selecciona varios trabajadores para asignarles un curso, cambiarlos de departamento en bloque o gestionar departamentos desde los accesos rápidos.',
                ],
                [
                    'title' => 'Completa la Ficha del Trabajador (datos y edición)',
                    'detail' => 'Entra en la ficha de un trabajador para consultar o editar sus datos personales, ID RRHH, departamento, fecha de alta/baja y documentación asociada.',
                ],
                [
                    'title' => 'Registra sus Tallas de vestuario y calzado',
                    'detail' => 'En la pestaña o pantalla de Tallas indica las medidas de cada prenda/EPI (camiseta, pantalón, chaqueta, calzado, guantes...) para que aparezcan automáticamente al hacer salidas de almacén.',
                ],
                [
                    'title' => 'Asigna Puestos de Trabajo / Perfiles Formativos',
                    'detail' => 'Vincula al trabajador los puestos que desempeña. Cada puesto define qué cursos y qué EPIs son obligatorios para poder trabajar con seguridad.',
                ],
                [
                    'title' => 'Configura Puestos, Catálogo de EPIs y Auditoría',
                    'detail' => 'Desde Puestos de Trabajo define los cursos y EPIs requeridos por cada perfil, personaliza el pie/encabezado del PDF oficial de entrega de EPIs y revisa la pantalla de Auditoría de Puestos para detectar carencias.',
                ],
            ],
            'rules' => [
                'Asignar un puesto a un trabajador hereda automáticamente la lista de cursos y EPIs obligatorios definidos en ese perfil.',
                'Las entregas de EPIs desde Salida de Inventario quedan registradas en el historial del trabajador para su firma o consulta en PDF.',
            ],
            'faqs' => [
                [
                    'q' => '¿Dónde configuro los EPIs que lleva cada puesto?',
                    'a' => 'En la sección Puestos de Trabajo / Perfiles Formativos y en Gestionar EPIs puedes vincular los equipos de protección con los artículos reales del almacén.',
                ],
            ],
        ],

        // 12. CURSOS Y FORMACIÓN
        [
            'id' => 'cursos-perfiles',
            'area' => 'RRHH y PRL',
            'title' => 'Cursos, Certificados y Alertas PRL',
            'icon' => 'fas fa-graduation-cap',
            'route_name' => 'cursos.index',
            'cta' => 'Ir a Cursos',
            'tour_id' => 'cursos-index',
            'tour_route_name' => 'cursos.index',
            'keywords' => 'cursos formacion prl caducidad certificado apto renovacion alertas correo',
            'summary' => 'Controla la matriz formativa de toda la plantilla: crea cursos con validez y preaviso, registra fechas de realización y certificados PDF por trabajador, y automatiza alertas de caducidad por correo.',
            'flow' => [
                ['label' => '1. Catálogo Cursos', 'sub' => 'Validez y días aviso'],
                ['label' => '2. Expediente Alumno', 'sub' => 'Fecha, aptitud y PDF'],
                ['label' => '3. Alertas y Envíos', 'sub' => 'Caducados / Pendientes'],
            ],
            'steps' => [
                [
                    'title' => 'Crea los Cursos en el catálogo formativo',
                    'detail' => 'Pulsa Nuevo Curso, indica Categoría (existente o nueva), Nombre oficial, Descripción, Meses de validez (déjalo vacío si no caduca) y Días de aviso previo antes de pasar a estado "En Aviso".',
                ],
                [
                    'title' => 'Consulta y edita cursos desde Gestionar Cursos',
                    'detail' => 'Usa el buscador en vivo por nombre o categoría para entrar en la ficha de asistentes de un curso (con exportación a CSV y PDF oficial), editar su vigencia o eliminarlo si no está en uso.',
                ],
                [
                    'title' => 'Filtra trabajadores en la Matriz Formativa principal',
                    'detail' => 'En Cursos busca por nombre de trabajador, filtra por departamento o estado formativo (caducados, en aviso, sin revisar o al día) y activa/desactiva la vista de bajas.',
                ],
                [
                    'title' => 'Actualiza el expediente formativo de cada trabajador',
                    'detail' => 'Al seleccionar un trabajador verás sus Perfiles Formativos y la tabla de cursos: en cada fila registra la Fecha de realización, marca si es Apto / No Apto, sube el certificado PDF, consulta el historial de renovaciones y guarda observaciones.',
                ],
                [
                    'title' => 'Supervisa caducidades en Alertas de Cursos',
                    'detail' => 'Revisa el panel de Alertas para ver al instante los trabajadores con cursos caducados, próximos a vencer o marcados como No Apto, con acceso directo a su expediente.',
                ],
                [
                    'title' => 'Configura los envíos automáticos y manuales de correo PRL',
                    'detail' => 'En Configurar Alertas PRL añade o quita destinatarios de correo, define día y hora de envío automático y usa los botones de envío manual inmediato cuando necesites lanzar un reporte al instante.',
                ],
            ],
            'rules' => [
                'Los estados (Al día, En Aviso, Caducado, No Apto) se calculan automáticamente a partir de la fecha de realización, los meses de validez y los días de aviso previo del curso.',
                'Subir un nuevo certificado conserva el historial de renovaciones anteriores para auditorías.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo enviar un aviso de caducidades por correo sin esperar al día programado?',
                    'a' => 'Sí, en Configurar Alertas PRL dispones de botones de envío manual inmediato para Reporte de Caducidades y Aviso de Pendientes.',
                ],
            ],
        ],

        // 13. MAQUINARIA, EQUIPOS Y CALIBRABLES
        [
            'id' => 'herramientas-activos',
            'area' => 'Maquinaria y Activos',
            'title' => 'Equipos Calibrables, Equipos IT y Planta',
            'icon' => 'fas fa-tools',
            'route_name' => 'herramientas.calibrables.index',
            'cta' => 'Ir a Calibrables',
            'tour_id' => 'calibrables-index',
            'tour_route_name' => 'herramientas.calibrables.index',
            'keywords' => 'herramientas calibrables equipos it planta maquinaria certificado manual qr custodio csv',
            'summary' => 'Gestiona el inventario técnico de la sede en sus tres submódulos —Equipos Calibrables, Equipos IT y Maquinaria de Planta— con seguimiento metrológico, custodios, partes/eventos, manuales PDF, QR y carga CSV.',
            'flow' => [
                ['label' => '1. Alta de Activo', 'sub' => 'Datos, clase y ubicación'],
                ['label' => '2. Custodio y Estado', 'sub' => 'Asignación rápida'],
                ['label' => '3. Eventos / Manuales', 'sub' => 'Certificados y partes'],
                ['label' => '4. QR en Campo', 'sub' => 'Verificación móvil'],
            ],
            'steps' => [
                [
                    'title' => 'Accede al submódulo que necesites según tus permisos',
                    'detail' => 'En el menú lateral elige Equipos Calibrables (metrología), Equipos IT (ordenadores, móviles, tablets) o Maquinaria de Planta. Cada submódulo muestra sus tarjetas de resumen, buscador y filtros por estado, ubicación, alerta, departamento y clase.',
                ],
                [
                    'title' => 'Da de alta un nuevo activo (o importa CSV en Planta)',
                    'detail' => 'Pulsa Nuevo equipo y rellena identificación (nombre, código, nº de serie, marca, modelo, departamento), selecciona o crea al vuelo la Clase y la Ubicación, y asigna el trabajador custodio. En Planta también puedes usar Importar CSV para carga masiva.',
                ],
                [
                    'title' => 'Completa parámetros metrológicos y certificados (en Calibrables)',
                    'detail' => 'Indica rango de medida, clase de exactitud, tolerancia, incertidumbre, fecha de última y próxima calibración, nº de certificado, laboratorio y adjunta el certificado en PDF.',
                ],
                [
                    'title' => 'Usa los botones rápidos de la tarjeta en el listado',
                    'detail' => 'Sin entrar en la ficha puedes cambiar el estado operativo desde el selector rápido, abrir la foto en grande para identificar visualmente el equipo o pulsar Asignar Custodio para entregarlo o reasignarlo a otro trabajador.',
                ],
                [
                    'title' => 'Registra calibraciones, mantenimientos o averías en la Ficha',
                    'detail' => 'Dentro de Ver Ficha pulsa Añadir Registro, elige el tipo de evento (calibración, mantenimiento, avería, movimiento...), actualiza fechas si aplica y adjunta el PDF o foto del certificado o parte de trabajo.',
                ],
                [
                    'title' => 'Sube el Manual técnico y utiliza el Código QR del equipo',
                    'detail' => 'En Maquinaria de Planta puedes subir el manual técnico PDF oficial, que quedará automáticamente accesible junto con el estado del equipo al escanear su Código QR desde el móvil. También puedes exportar cualquier listado a CSV.',
                ],
            ],
            'rules' => [
                'El acceso al apartado de Herramientas/Activos se muestra automáticamente si tienes permiso en cualquiera de sus submódulos (Calibrables, Equipos o Planta).',
                'Todos los cambios de estado, custodio, certificados y partes quedan guardados en la bitácora cronológica del equipo.',
            ],
            'faqs' => [
                [
                    'q' => '¿Qué ve un operario si escanea el QR de un equipo calibrable o de planta?',
                    'a' => 'Ve al instante los datos identificativos del equipo, su semaforización/estado de calibración o mantenimiento y el acceso al manual técnico PDF si está subido.',
                ],
            ],
        ],

        // 14. ALERTAS DE MANTENIMIENTO Y CALIBRACIÓN
        [
            'id' => 'alertas-mantenimiento',
            'area' => 'Maquinaria y Activos',
            'title' => 'Alertas de Calibración y Mantenimiento',
            'icon' => 'fas fa-bell',
            'route_name' => 'herramientas.alertas.index',
            'cta' => 'Ir a Alertas',
            'tour_id' => 'herramientas-alertas-index',
            'tour_route_name' => 'herramientas.alertas.index',
            'keywords' => 'alertas calibracion mantenimiento revision caducado proximo vencer umbral correo',
            'summary' => 'Centraliza los vencimientos de calibraciones y mantenimientos de maquinaria, filtra por urgencia y configura los días de preaviso y destinatarios de alertas.',
            'flow' => [
                ['label' => '1. Detectar Vencimientos', 'sub' => 'Próximos y caducados'],
                ['label' => '2. Renovar en Ficha', 'sub' => 'Subir certificado/parte'],
                ['label' => '3. Configurar Avisos', 'sub' => 'Días y destinatarios'],
            ],
            'steps' => [
                [
                    'title' => 'Revisa el panel de Alertas de Activos',
                    'detail' => 'Consulta los equipos que están próximos a vencer (ámbar) o caducados (rojo) tanto en calibraciones metrológicas como en revisiones de planta.',
                ],
                [
                    'title' => 'Filtra por tipo de alerta o urgencia',
                    'detail' => 'Acota el listado para priorizar los equipos críticos o vencidos que requieren intervención inmediata antes de salir a obra.',
                ],
                [
                    'title' => 'Accede al equipo para registrar la renovación',
                    'detail' => 'Haz clic en el equipo afectado para abrir su ficha, añadir el nuevo registro de calibración o mantenimiento con su certificado PDF y actualizar la próxima fecha de vencimiento.',
                ],
                [
                    'title' => 'Ajusta la configuración de alertas',
                    'detail' => 'En Configurar Alertas define con cuántos días de antelación debe avisar el sistema y qué responsables reciben las notificaciones.',
                ],
            ],
            'rules' => [
                'La alerta desaparece automáticamente cuando se registra un nuevo evento de calibración o mantenimiento con una próxima fecha futura.',
            ],
            'faqs' => [
                [
                    'q' => '¿Por qué un equipo sigue saliendo como caducado tras enviarlo a calibrar?',
                    'a' => 'Debes entrar en su ficha y registrar el evento de calibración indicando la nueva fecha de próxima calibración para que el semáforo vuelva a verde.',
                ],
            ],
        ],

        // 15. DASHBOARD Y GRÁFICAS
        [
            'id' => 'dashboard-graficas',
            'area' => 'Dirección y Análisis',
            'title' => 'Dashboard Ejecutivo y Gráficas',
            'icon' => 'fas fa-chart-line',
            'route_name' => 'home',
            'cta' => 'Ir al Dashboard',
            'tour_id' => 'dashboard',
            'tour_route_name' => 'home',
            'keywords' => 'dashboard graficas kpi indicadores facturacion estadisticas personalizada',
            'summary' => 'Visualiza en tiempo real la evolución comercial, facturación, estado de bolsas, pedidos y métricas operativas de la sede, y crea tus propias gráficas personalizadas.',
            'flow' => [
                ['label' => '1. Filtros', 'sub' => 'Periodo y métricas'],
                ['label' => '2. KPIs y Gráficas', 'sub' => 'Resumen de sede'],
                ['label' => '3. Gráfica Propia', 'sub' => 'Constructor visual'],
            ],
            'steps' => [
                [
                    'title' => 'Comprueba la sede activa y aplica los filtros temporales',
                    'detail' => 'En la parte superior del Dashboard selecciona el rango de fechas o periodo que quieres analizar para recalcular todos los indicadores.',
                ],
                [
                    'title' => 'Interpreta los KPIs principales y las gráficas estándar',
                    'detail' => 'Revisa las tarjetas de resumen (presupuestado, pedidos, albaranes, bolsas y estado operativo) y pasa el ratón por las gráficas para ver importes exactos.',
                ],
                [
                    'title' => 'Crea una Gráfica Personalizada (si tienes permiso)',
                    'detail' => 'Pulsa en Nueva gráfica personalizada, elige origen de datos, agrupación, tipo de visualización y título para añadir un panel a medida a tu cuadro de mando.',
                ],
            ],
            'rules' => [
                'Los datos del Dashboard corresponden a la sede activa seleccionada y respetan los permisos de visualización/gestión de gráficas del usuario.',
            ],
            'faqs' => [
                [
                    'q' => '¿Por qué no veo el botón de crear gráficas personalizadas?',
                    'a' => 'Necesitas tener asignado el permiso de gestión de gráficas o rol de administración; con permiso solo de lectura podrás consultarlas sin modificarlas.',
                ],
            ],
        ],

        // 16. ADMINISTRACIÓN, SEDES Y AUDITORÍA
        [
            'id' => 'administracion-sistema',
            'area' => 'Administración',
            'title' => 'Sedes, Usuarios, Permisos y Auditoría',
            'icon' => 'fas fa-user-shield',
            'route_name' => 'usuarios.index',
            'cta' => 'Ir a Usuarios',
            'tour_id' => 'usuarios-index',
            'tour_route_name' => 'usuarios.index',
            'keywords' => 'usuarios roles permisos matriz sedes proyectos auditoria log huerfanos admin',
            'summary' => 'Administra sedes/proyectos y qué usuarios acceden a cada una, gestiona cuentas y matriz granular de permisos por submódulo, audita acciones en el log y rescata registros huérfanos.',
            'flow' => [
                ['label' => '1. Sedes / Proyectos', 'sub' => 'Crear y asignar usuarios'],
                ['label' => '2. Usuarios y Matriz', 'sub' => 'Permisos por submódulo'],
                ['label' => '3. Auditoría / Huérfanos', 'sub' => 'Log y rescate'],
            ],
            'steps' => [
                [
                    'title' => 'Crea Sedes/Proyectos y asigna usuarios',
                    'detail' => 'En Sedes/Proyectos da de alta nuevas delegaciones o proyectos, edita sus datos y entra en su ficha para añadir o quitar qué usuarios del sistema tienen acceso a esa sede.',
                ],
                [
                    'title' => 'Crea y gestiona las cuentas de Usuarios',
                    'detail' => 'En Usuarios pulsa Nuevo Usuario para crear la cuenta con nombre, email, contraseña y rol base, o edita cuentas existentes desde su ficha.',
                ],
                [
                    'title' => 'Configura la Matriz de Permisos por submódulo',
                    'detail' => 'En Permisos del usuario activa o desactiva de forma independiente cada submódulo (Presupuestos, Bolsas, Pedidos, Albaranes, Calibrables, Equipos, Planta, Inventario, Personal, Cursos, Gráficas...). Los menús padre aparecerán automáticamente si el usuario tiene acceso al menos a uno de sus submódulos.',
                ],
                [
                    'title' => 'Consulta el Log de Actividad para auditar cambios',
                    'detail' => 'En Registro de Actividad filtra por usuario, módulo o fecha para comprobar quién creó, modificó o eliminó cualquier registro del sistema.',
                ],
                [
                    'title' => 'Rescata registros en Administración de Huérfanos',
                    'detail' => 'Si existen datos sin sede asignada tras una importación o cambio, entra en Registros Huérfanos, inspecciona sus atributos y dependencias en el modal de detalle y aplica la sede sugerida en un clic.',
                ],
            ],
            'rules' => [
                'Asigna permisos por submódulo siguiendo el principio de mínimo privilegio: cada usuario verá únicamente las pantallas autorizadas.',
                'Revisa el detalle y dependencias de un registro huérfano antes de reasignarlo o eliminarlo.',
            ],
            'faqs' => [
                [
                    'q' => 'Si doy permiso a un usuario solo en Equipos Calibrables, ¿verá el menú Herramientas?',
                    'a' => 'Sí. Igual que en Área Comercial, los menús agrupadores se muestran automáticamente cuando el usuario tiene permiso en al menos uno de sus submódulos.',
                ],
            ],
        ],

        // 17. MI PERFIL
        [
            'id' => 'perfil-usuario',
            'area' => 'Administración',
            'title' => 'Mi Perfil y Seguridad de Cuenta',
            'icon' => 'fas fa-user-cog',
            'route_name' => 'profile.show',
            'cta' => 'Ir a Mi Perfil',
            'tour_id' => 'profile-show',
            'tour_route_name' => 'profile.show',
            'keywords' => 'perfil cuenta contraseña password datos personales usuario sesion',
            'summary' => 'Consulta los datos de tu cuenta, verifica tu rol y sedes asignadas, actualiza tu información personal y cambia tu contraseña de acceso de forma segura.',
            'flow' => [
                ['label' => '1. Ver Perfil', 'sub' => 'Datos y rol actual'],
                ['label' => '2. Editar Datos', 'sub' => 'Nombre y correo'],
                ['label' => '3. Contraseña', 'sub' => 'Cambio seguro'],
            ],
            'steps' => [
                [
                    'title' => 'Consulta tu ficha en Mi Perfil',
                    'detail' => 'Accede desde el menú superior de tu usuario a Mi Perfil para revisar tu nombre, correo electrónico, rol asignado y sedes disponibles.',
                ],
                [
                    'title' => 'Edita tus datos o actualiza tu contraseña',
                    'detail' => 'Pulsa Editar Perfil para modificar tu información básica o introduce tu contraseña actual y una nueva contraseña segura para actualizar tus credenciales.',
                ],
            ],
            'rules' => [
                'No compartas tus credenciales de acceso: todas las acciones de inventario, albaranes y certificados quedan registradas a nombre de tu usuario.',
            ],
            'faqs' => [
                [
                    'q' => '¿Puedo cambiar mi propio rol o mis permisos desde Mi Perfil?',
                    'a' => 'No. Por seguridad, los roles, permisos y asignación de sedes solo puede modificarlos un administrador desde el módulo de Usuarios.',
                ],
            ],
        ],
    ],

    'glossary' => [
        [
            'term' => 'Presupuesto',
            'desc' => 'Oferta económica formal enviada al cliente con partidas, precios unitarios y margen %. Sirve de base para generar Bolsas Globales o Pedidos.',
        ],
        [
            'term' => 'Bolsa Global',
            'desc' => 'Fondo económico con un importe tope (€) para un cliente que se va consumiendo poco a poco a medida que se le imputan albaranes.',
        ],
        [
            'term' => 'Pedido de Cliente',
            'desc' => 'Orden de compra cerrada con líneas concretas (unidades, precio y margen) que se van certificando total o parcialmente mediante albaranes.',
        ],
        [
            'term' => 'Albarán',
            'desc' => 'Documento de ejecución/entrega imputado a una Bolsa o Pedido hasta cuadrar exactamente su importe total (Pendiente de asignar = 0,00 €).',
        ],
        [
            'term' => 'Centro de Coste (CC)',
            'desc' => 'Código interno de obra, contrato o proyecto utilizado para imputar y agrupar presupuestos y albaranes.',
        ],
        [
            'term' => 'Stock Mínimo y Variante',
            'desc' => 'Cada artículo de inventario puede desglosarse en tallas o modelos (variantes) y activar alertas visuales al bajar de su stock mínimo.',
        ],
        [
            'term' => 'Perfil Formativo / Puesto',
            'desc' => 'Plantilla que define qué cursos de PRL y qué EPIs son obligatorios para cualquier trabajador asignado a ese puesto.',
        ],
        [
            'term' => 'Custodio de Activo',
            'desc' => 'Trabajador responsable de la custodia y uso de un equipo calibrable, equipo IT o maquinaria de planta en una ubicación concreta.',
        ],
    ],

    'global_faqs' => [
        [
            'q' => '¿Por qué no veo un módulo en el menú lateral aunque aparece mencionado en otras pantallas?',
            'a' => 'Tanto el menú lateral como este Centro de Ayuda filtran automáticamente los módulos según los permisos de tu usuario y la sede activa. Si necesitas acceso a otro submódulo, solicítalo al administrador.',
        ],
        [
            'q' => '¿Qué diferencia hay entre una guía de esta pantalla y el botón «Tour guiado» (?) de cada vista?',
            'a' => 'Aquí tienes la explicación completa del flujo de negocio y los pasos de principio a fin. El botón de Tour guiado te lleva a la pantalla real del módulo y te señala campo por campo qué hace cada elemento.',
        ],
        [
            'q' => '¿Se guardan los pasos que marco en el checklist de progreso?',
            'a' => 'Sí, tu avance en cada guía se guarda automáticamente en tu navegador para que puedas retomar cualquier procedimiento donde lo dejaste.',
        ],
        [
            'q' => '¿Por qué los datos cambian al cambiar de sede en la barra superior?',
            'a' => 'MoncobraCRM separa clientes, presupuestos, bolsas, pedidos, albaranes, inventario, maquinaria y QRs por sede para evitar mezclar operaciones entre delegaciones.',
        ],
        [
            'q' => '¿Dónde puedo descargar el manual completo en PDF?',
            'a' => 'En la cabecera superior de este Centro de Ayuda y en la barra inferior tienes el botón «Manual PDF completo» para abrirlo o descargarlo en cualquier momento.',
        ],
    ],
];
