<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowRight,
    BookOpen,
    CalendarDays,
    CalendarRange,
    CheckCircle2,
    ChefHat,
    ClipboardList,
    FileSpreadsheet,
    HelpCircle,
    Keyboard,
    Layers,
    Lightbulb,
    ListChecks,
    MapPin,
    Printer,
    ShoppingCart,
    Sparkles,
} from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref, type Component } from 'vue';

// ---------------------------------------------------------------------------
// Texto con **negritas**: se parte en segmentos para no usar v-html.
// ---------------------------------------------------------------------------
const segments = (text: string) =>
    text
        .split(/(\*\*[^*]+\*\*)/g)
        .filter(Boolean)
        .map((part) => (part.startsWith('**') ? { bold: true, text: part.slice(2, -2) } : { bold: false, text: part }));

type Callout = { kind: 'tip' | 'warn' | 'info'; text: string };
type Task = { title: string; steps: string[]; callout?: Callout };
type Column = { name: string; desc: string };
type Module = {
    id: string;
    step: number;
    title: string;
    menu: string;
    href: string;
    icon: Component;
    // Clases completas (Tailwind no detecta clases armadas por concatenación).
    accent: { chip: string; ring: string; soft: string; text: string; bar: string };
    purpose: string;
    output: string;
    layout: { zone: string; desc: string }[];
    tasks: Task[];
    columns?: { title: string; items: Column[] };
    notes: Callout[];
};

const modules: Module[] = [
    {
        id: 'alimentos',
        step: 1,
        title: 'Alimentos & Recetario (Quebrados)',
        menu: 'Alimentos',
        href: '/food',
        icon: ChefHat,
        accent: {
            chip: 'bg-emerald-600 text-white',
            ring: 'ring-emerald-200 dark:ring-emerald-900',
            soft: 'bg-emerald-50 dark:bg-emerald-950/40',
            text: 'text-emerald-700 dark:text-emerald-400',
            bar: 'from-emerald-500 to-teal-500',
        },
        purpose:
            'Es la base de todo: aquí se registra cada plato con su **quebrado** (receta en gramos por ración), sus categorías, sus niveles de aplicación y sus valores nutricionales. Todo lo que se programe después hereda el costo y las calorías calculados aquí.',
        output: 'Platos con receta completa por nivel, costo por ración y kcal.',
        layout: [
            {
                zone: 'Panel izquierdo · Platos y Recetas',
                desc: 'Catálogo con buscador, filtro por categoría y los botones Importar y Nuevo. El número junto al título indica cuántos platos coinciden con el filtro.',
            },
            {
                zone: 'Panel derecho · Editor',
                desc: 'Datos básicos del plato, categorías, pestañas de niveles de aplicación y la tabla de insumos del recetario activo, con totales al pie.',
            },
            {
                zone: 'Valores Nutricionales',
                desc: 'Panel de dosificación con macronutrientes: energía, agua, proteína, lípidos, carbohidratos totales y disponibles, y fibra.',
            },
        ],
        tasks: [
            {
                title: 'Crear un plato nuevo',
                steps: [
                    'Pulse **Nuevo** en el panel izquierdo (o **Crear Nuevo Plato** si no hay ninguno seleccionado).',
                    'Escriba el **Nombre del Plato** (ej. "Lomo Saltado Especial") y una **Descripción** breve.',
                    'En **Categorías** pulse **Seleccionar** y marque las categorías a las que pertenece (Entrada, Fondo, Postre, etc.). Las categorías son las que luego se cruzan con la Estructura de Menú.',
                    'En **Niveles de Aplicación (Recetarios)** pulse **Añadir Nivel** y elija el nivel (por ejemplo Master, Staff, Empleado u Obrero). Cada nivel tiene su propia receta.',
                    'Con la pestaña del nivel activa, escriba en **Agregar ingrediente…** y elija el insumo de la lista. Pulse **Esc** para cerrar el buscador.',
                    'Ingrese la **Cantidad** en gramos por ración. El sistema calcula costo base, materia prima, desecho, producto final y calorías.',
                    'Revise los totales del pie (**Peso Bruto**, **Mermas Totales**, **kcal**, **Costo Receta**) y guarde con **Ctrl + S** o el botón de guardar.',
                ],
                callout: {
                    kind: 'tip',
                    text: 'Mientras haya cambios pendientes verá la etiqueta **Sin guardar**. Si cambia de plato antes de guardar, el sistema pregunta si desea descartar los **Cambios sin guardar**.',
                },
            },
            {
                title: 'Agregar otro nivel copiando el Master',
                steps: [
                    'Con el plato abierto pulse **Añadir Nivel** y elija el nuevo nivel (ej. Obrero).',
                    'En la pestaña del nuevo nivel pulse **Duplicar ingredientes (Master)**: se copia la receta del nivel Master (o del primer nivel que tenga insumos).',
                    'Ajuste solo las cantidades que cambian para ese comensal (por ejemplo, porción de proteína más grande) y guarde.',
                ],
                callout: {
                    kind: 'info',
                    text: 'El nivel de receta es el que se usa después en Ciclos y Planificación para costear y para calcular el pedido de compra. Un plato sin receta en el nivel pedido aparece como **sin receta**.',
                },
            },
            {
                title: 'Ajustar un insumo (proveedor, merma y sustitutos)',
                steps: [
                    'En la fila del insumo pulse el botón de **Ajustes**: se abre el panel **Ajustes de Ingrediente**.',
                    'En **Proveedor y Precios** puede elegir otro proveedor para **simular** el costo. No se guarda: el quebrado siempre se costea con el proveedor activo de cada ciudad (módulo Proveedores).',
                    'En **Cálculo de Insumo** revise cantidad, materia prima, producto final y merma total.',
                    'En **Sugerencias de sustitutos** puede elegir otro producto: al guardar, **reemplaza** el insumo en la receta. Solo aparecen productos con proveedor activo en la ciudad de abastecimiento.',
                    'Pulse **Aplicar** para confirmar, **Restablecer** para volver a los valores originales o **Cerrar** para salir sin cambios.',
                ],
            },
            {
                title: 'Ver costos por ciudad',
                steps: [
                    'Use el selector **Precios de …** sobre la tabla para ver el quebrado con los proveedores activos de otra ciudad.',
                    'El indicador de cobertura le dice si **todos los insumos tienen proveedor activo** en esa ciudad o cuáles faltan.',
                    'Un insumo sin proveedor en la ciudad muestra el precio de otra ciudad (indicado debajo del precio) o **Sin precio** si ninguna ciudad lo tiene.',
                ],
                callout: {
                    kind: 'warn',
                    text: 'La ciudad elegida aquí es solo para consultar. **No se guarda en el quebrado**: cada ciclo y programación usa la ciudad de abastecimiento configurada para su comedor.',
                },
            },
            {
                title: 'Duplicar, eliminar e importar platos',
                steps: [
                    'Pase el cursor sobre un plato de la lista para ver los íconos **Duplicar plato** y **Eliminar plato**. Duplicar es la forma más rápida de crear una variante.',
                    'Para cargas masivas use **Importar** y seleccione el archivo Excel con la plantilla de platos.',
                    'Use el filtro **Todas las categorías** para revisar una categoría completa (ej. todos los postres).',
                ],
                callout: {
                    kind: 'warn',
                    text: 'Eliminar un plato pide confirmación (**¿Estás seguro?**). Si el plato ya se usa en ciclos, prefiera duplicarlo y corregir la copia.',
                },
            },
        ],
        columns: {
            title: 'Cómo leer la tabla del quebrado',
            items: [
                { name: 'Insumo', desc: 'Producto de la receta.' },
                { name: 'P. Unit', desc: 'Precio por kilo/unidad del proveedor activo.' },
                { name: 'P. x Gr', desc: 'Precio unitario ÷ 1000: costo de un gramo.' },
                { name: 'Cantidad · Und', desc: 'Gramos (o unidad) por ración.' },
                { name: 'Costo Base', desc: 'Cantidad × precio por gramo.' },
                { name: 'Mat. Prima', desc: 'Peso bruto que se compra y entra a cocina.' },
                { name: 'Desecho', desc: 'Merma: cáscaras, huesos, líquido de cocción, etc.' },
                { name: 'Prod. Final', desc: 'Peso neto servido en el plato.' },
                { name: 'Calorías', desc: 'kcal aportadas por el insumo en esa cantidad.' },
            ],
        },
        notes: [
            {
                kind: 'info',
                text: 'Las calorías dependen del factor Atwater y de la composición del insumo. Si un valor parece raro, revise el insumo en el módulo de Insumos o Atwater.',
            },
        ],
    },
    {
        id: 'estructura',
        step: 2,
        title: 'Estructura de Menú',
        menu: 'Estructura de Menú',
        href: '/food/structure-menu',
        icon: Layers,
        accent: {
            chip: 'bg-sky-600 text-white',
            ring: 'ring-sky-200 dark:ring-sky-900',
            soft: 'bg-sky-50 dark:bg-sky-950/40',
            text: 'text-sky-700 dark:text-sky-400',
            bar: 'from-sky-500 to-cyan-500',
        },
        purpose:
            'Define **qué se sirve** en un servicio (desayuno, almuerzo, cena…) de un comedor: las categorías del menú, su orden, el porcentaje de ración de cada una y los **límites de costo** (inferior y superior) frente al precio de venta.',
        output: 'Una estructura vigente por servicio, que usan Ciclos y Planificación como plantilla y semáforo.',
        layout: [
            {
                zone: 'Paso 1 · Ubicación',
                desc: 'Selectores de Mina, Unidad minera, Comedor y Servicio. La estructura queda asociada al servicio elegido.',
            },
            {
                zone: 'Barra de acciones',
                desc: 'Añadir Categoría a Estructura, Precio Venta, indicador Costo/Precio, Guardar Nueva / Actualizar y el listado de Estructuras guardadas.',
            },
            {
                zone: 'Tabla de categorías',
                desc: 'Una fila por categoría con volumen, % de ración y costos; abajo, el Resumen con % Ración Total y costos inferior y superior.',
            },
        ],
        tasks: [
            {
                title: 'Armar la estructura de un servicio',
                steps: [
                    'Elija **Mina → Unidad minera → Comedor → Servicio**. Si el servicio ya tiene estructura, se carga sola.',
                    'Pulse **Añadir Categoría a Estructura**, busque la categoría y agréguela. Repita para cada componente del menú.',
                    'Complete en cada fila el **Orden**, el **Volumen Referencial** (ej. 250 ml, 180 g) y el **% Ración**.',
                    'Ingrese el **Costo unitario mínimo (L.Inferior)** y el **Costo unitario máximo (L.Superior)** de cada categoría. Los totales se calculan solos: costo unitario × % ración ÷ 100.',
                    'Escriba el **Precio Venta** del servicio y revise el indicador **Costo/Precio**.',
                    'Asigne un nombre a la estructura y pulse **Guardar Nueva**. Si está editando una ya guardada, pulse **Actualizar**.',
                ],
                callout: {
                    kind: 'warn',
                    text: 'La suma de **% Ración** debe llegar a **100%**. Si no, el resumen lo marca y verá el aviso "La suma de % ración no llega a 100%".',
                },
            },
            {
                title: 'Trabajar con varias estructuras',
                steps: [
                    'Abra **Estructuras guardadas** y use **Buscar estructura…** para encontrarla.',
                    'Haga clic en una estructura para cargarla en la tabla; la papelera la elimina.',
                    'La etiqueta **Vigente** marca la más reciente del servicio: **es la que usan Ciclos y Programación** para los límites de costo.',
                    'Use **Limpiar tabla** para empezar de cero sin borrar las estructuras guardadas.',
                ],
                callout: {
                    kind: 'tip',
                    text: 'Si crea una estructura nueva para un servicio que ya tiene otra, el sistema pregunta **¿Crear otra estructura para este servicio?** La nueva pasará a ser la vigente.',
                },
            },
        ],
        columns: {
            title: 'Indicador Costo / Precio',
            items: [
                { name: 'Verde · saludable', desc: 'El costo superior deja margen frente al precio de venta.' },
                { name: 'Ámbar · ajustado', desc: 'El margen es estrecho: revise límites o precio.' },
                { name: 'Rojo · pérdida', desc: 'El costo superior supera el precio de venta.' },
            ],
        },
        notes: [],
    },
    {
        id: 'ciclos',
        step: 3,
        title: 'Ciclos de Menú',
        menu: 'Ciclos',
        href: '/cycles',
        icon: CalendarRange,
        accent: {
            chip: 'bg-violet-600 text-white',
            ring: 'ring-violet-200 dark:ring-violet-900',
            soft: 'bg-violet-50 dark:bg-violet-950/40',
            text: 'text-violet-700 dark:text-violet-400',
            bar: 'from-violet-500 to-fuchsia-500',
        },
        purpose:
            'Un ciclo es la **rotación de platos** de un servicio durante N días (por ejemplo 21 o 28 días). Se arma sobre la estructura del servicio: cada fila es una categoría y cada columna un día. El semáforo compara el costo de cada plato con los límites de la estructura.',
        output: 'Ciclos guardados por servicio, listos para cargarse en la Planificación semanal.',
        layout: [
            { zone: 'Cabecera', desc: 'Nuevo Ciclo, Exportar (con o sin calorías), Ajustes (ciclos guardados) y Guardar Ciclo / Guardar Cambios.' },
            {
                zone: 'Ubicación y días',
                desc: 'Selectores de mina, unidad, comedor y servicio; Número de Días y Generar Columnas; ciudad de Abastecimiento y Recalcular costos.',
            },
            {
                zone: 'Grilla del ciclo',
                desc: 'Columnas Ord, Estructura del Menú, Semáforo y D1…Dn. Flechas para días anteriores/siguientes e Ir al día.',
            },
        ],
        tasks: [
            {
                title: 'Crear un ciclo',
                steps: [
                    'Pulse **Nuevo Ciclo** y elija mina, unidad, comedor y servicio.',
                    'Si el servicio tiene varias estructuras, el sistema le pide **Seleccionar Estructura**; la marcada **Vigente** es la recomendada.',
                    'Escriba el **Número de Días** del ciclo y pulse **Generar Columnas**.',
                    'En cada celda pulse **Agregar plato**: se abre **Buscar Plato**. Filtre por categoría y nivel, revise el costo y las calorías de cada receta y pulse **Asignar**.',
                    'Si el plato se repite toda la rotación (ej. pan o refresco), marque **Replicar para todos los días** antes de asignar.',
                    'Al terminar pulse **Guardar Ciclo**. Después de cargarlo, el botón cambia a **Guardar Cambios**.',
                ],
                callout: {
                    kind: 'info',
                    text: 'Si un plato no aparece con su nivel muestra **Sin quebrado: créelo en Quebrados para poder asignarlo**. Vuelva a Alimentos y agréguele receta en ese nivel.',
                },
            },
            {
                title: 'Leer el semáforo de costos',
                steps: [
                    'La columna **Semáforo** resume el costo promedio de la fila frente al rango de la estructura.',
                    'Cada celda muestra el costo del plato del día en S/.',
                    'Pulse **Ver gráfico** para ver dónde cae el costo entre el **Mínimo** y el **Máximo** de la categoría (promedio de la fila o el día elegido).',
                    'Si cambiaron los precios de los proveedores, pulse **Recalcular costos** para volver a costear todos los platos.',
                ],
                callout: {
                    kind: 'warn',
                    text: 'Si aparece "Configure la ciudad de abastecimiento de la Unidad o el Comedor en Lugares", los costos se están calculando con la ciudad por defecto. Pida que se configure la ciudad del comedor.',
                },
            },
            {
                title: 'Corregir un quebrado desde el ciclo',
                steps: [
                    'En la celda del plato pulse **Ver / editar quebrado**.',
                    'Ajuste cantidades en la tabla y pulse **Guardar Cambios**. El sistema le dirá cuántos ciclos y programaciones usan esa receta.',
                    'Para quitar el plato de la celda use **Quitar plato asignado**.',
                ],
                callout: {
                    kind: 'warn',
                    text: 'Aquí está editando la **receta maestra**: el cambio se refleja en toda la aplicación, pero **no altera los ciclos ya guardados**.',
                },
            },
            {
                title: 'Cargar, comparar y copiar ciclos',
                steps: [
                    'Pulse **Ajustes** para abrir **Ajustes de Ciclos**: filtre por mina, unidad, comedor, servicio y fechas de guardado.',
                    '**Cargar** abre el ciclo en la grilla para editarlo.',
                    '**Comparar** busca platos que coinciden en el mismo día y categoría con el ciclo abierto y los marca como **Repetido**. Úselo para evitar monotonía entre ciclos consecutivos.',
                    '**Copiar** trae un ciclo como base. Si viene de otro servicio, se trae como copia nueva y el original no se toca.',
                ],
            },
            {
                title: 'Exportar el ciclo',
                steps: ['Pulse **Exportar** y elija **Con calorías** (para revisión nutricional) o **Sin calorías** (para publicar en el comedor).'],
                callout: {
                    kind: 'warn',
                    text: 'Si reduce el número de días, el sistema pregunta **¿Reducir a N días?**: los platos de los días que sobran se pierden.',
                },
            },
        ],
        columns: {
            title: 'Colores del semáforo',
            items: [
                { name: 'Verde · Óptimo', desc: 'Costo entre el límite inferior y el superior de la estructura.' },
                { name: 'Amarillo · Muy bajo', desc: 'Costo por debajo del L.Inf: posible ración insuficiente o insumo mal cargado.' },
                { name: 'Rojo · Muy alto', desc: 'Costo por encima del L.Sup: revise porciones o cambie el plato.' },
                { name: 'Gris · Sin asignar', desc: 'La fila o celda aún no tiene plato.' },
            ],
        },
        notes: [],
    },
    {
        id: 'planificacion',
        step: 4,
        title: 'Planificación Semanal',
        menu: 'Planificación',
        href: '/planning',
        icon: CalendarDays,
        accent: {
            chip: 'bg-orange-600 text-white',
            ring: 'ring-orange-200 dark:ring-orange-900',
            soft: 'bg-orange-50 dark:bg-orange-950/40',
            text: 'text-orange-700 dark:text-orange-400',
            bar: 'from-orange-500 to-amber-500',
        },
        purpose:
            'Convierte el ciclo en una **programación con fechas reales** para un comedor: qué plato se sirve cada día, a cuántos comensales (raciones) y en qué porcentaje. Desde aquí salen los reportes nutricionales y las órdenes de compra.',
        output: 'Programaciones guardadas, reportes PDF/Excel y órdenes de compra.',
        layout: [
            {
                zone: 'Pestaña Planificar',
                desc: 'Configuración (comedor, servicio y periodo, nivel de receta, ciclo de menú) y la Matriz de Programación.',
            },
            {
                zone: 'Pestaña Programaciones Guardadas',
                desc: 'Historial filtrable con selección múltiple, reportes combinados y acciones por programación.',
            },
            { zone: 'Ver Órdenes de Compra', desc: 'Acceso directo al módulo de Órdenes de Compra.' },
        ],
        tasks: [
            {
                title: 'Programar una semana',
                steps: [
                    'En **Configuración** elija **Mina, Unidad y Café / Comedor**.',
                    'En **Servicio y periodo** elija el **Servicio**, la fecha de **Inicio** y los **Días** (use − / + para ajustar).',
                    'Elija el **Nivel de receta**: se aplica a los platos que elija a mano. Los que vienen de un ciclo conservan su propio nivel.',
                    'En **Ciclo de menú** busque el ciclo (ej. "12") y pulse **Cargar**. El ciclo **Vigente** aparece destacado. La matriz se llena con los platos del ciclo.',
                    'En la fila **Raciones del Servicio** escriba los comensales de cada día. **Replicar 1er día →** copia el primer día a todos.',
                    'En cada celda ajuste el plato (**Elegir plato**), el **% de comensales** que lo toma y, si hace falta, el **nivel** de receta. **Replicar % 1er día →** copia el porcentaje a toda la fila.',
                    'Revise el **Costo del día** por comensal frente al **Precio venta** y pulse **Guardar Planificación**.',
                ],
                callout: {
                    kind: 'tip',
                    text: 'Use el % de comensales cuando hay opciones: por ejemplo, Fondo A al 60% y Fondo B al 40%. Así el pedido compra solo lo que realmente se servirá.',
                },
            },
            {
                title: 'Interpretar los costos de la matriz',
                steps: [
                    'Cada categoría muestra sus límites: **L.Inf S/ … · L.Sup S/ …** tomados de la estructura vigente.',
                    'Cada celda muestra el costo del plato, sus kcal y cuántos insumos no tienen precio.',
                    'Al pie de cada día, **Costo del día** suma el costo por raciones efectivas de cada plato. Si pasa el precio de venta verá **Supera el precio de venta**.',
                ],
            },
            {
                title: 'Editar o eliminar una programación',
                steps: [
                    'En **Programaciones Guardadas** pulse el lápiz (**Editar programación**). La pestaña Planificar muestra **Editando programación #…**.',
                    'Haga los cambios y guarde: se actualiza la misma programación, sin crear una nueva. Para cancelar pulse **Salir de edición**.',
                    'La papelera elimina la programación (pide confirmación).',
                ],
                callout: {
                    kind: 'warn',
                    text: 'Si la programación ya tiene órdenes de compra, el sistema lo avisa: **vuelva a generarlas** si cambia platos o raciones, porque la orden no se actualiza sola.',
                },
            },
            {
                title: 'Generar reportes y órdenes de compra',
                steps: [
                    'En **Programaciones Guardadas** filtre por mina, unidad, comedor, fechas de guardado o periodo.',
                    'Marque una o varias programaciones (o **Seleccionar todas**). Los reportes combinan todas las marcadas.',
                    '**Menú Semanal (Excel)**: menú para publicar o enviar al comedor.',
                    '**Orden de Compra**: genera un solo quebrado consolidado con los insumos de todas las marcadas. También puede generar una por fila con su botón **Orden de Compra**.',
                    'En **Reportes** elija el documento que necesite (ver tabla).',
                ],
                callout: {
                    kind: 'info',
                    text: 'Si alguna programación antigua tiene platos sin nivel, al generar el reporte el sistema pide un **nivel de respaldo**.',
                },
            },
            {
                title: 'Usar el Reporte de Compras Semanales',
                steps: [
                    'Marque las programaciones y elija **Reportes → Reporte de Compras Semanales**.',
                    'Elija la **Ciudad (precios)** y pulse **Generar Reporte**.',
                    'La página muestra, por comedor de destino y categoría, cada **Insumo** con su **Unidad**, **Total**, **Stock**, los precios de **todos los proveedores** y el **Mejor Precio**, con subtotales y **Total General**.',
                    'Pulse **Imprimir** para obtener una copia o **Volver a Planificación**.',
                ],
            },
        ],
        columns: {
            title: 'Reportes disponibles',
            items: [
                { name: 'Quebrado Semanal · PDF', desc: 'Receta de cada plato programado con cantidades por ración y totales.' },
                { name: 'Requerimiento x Producto · PDF', desc: 'Consolidado de insumos que necesita la semana.' },
                { name: 'Dosificación Nutricional · PDF', desc: 'Aporte nutricional de los platos programados.' },
                { name: 'Orden de Pedido Semanal · Excel', desc: 'Pedido consolidado con el proveedor más barato, listo para Compras.' },
                { name: 'Reporte de Compras Semanales', desc: 'Página interactiva por comedor con todos los proveedores y el mejor precio.' },
            ],
        },
        notes: [],
    },
    {
        id: 'compras',
        step: 5,
        title: 'Órdenes de Compra',
        menu: 'Órdenes de Compra',
        href: '/purchase-orders',
        icon: ShoppingCart,
        accent: {
            chip: 'bg-rose-600 text-white',
            ring: 'ring-rose-200 dark:ring-rose-900',
            soft: 'bg-rose-50 dark:bg-rose-950/40',
            text: 'text-rose-700 dark:text-rose-400',
            bar: 'from-rose-500 to-red-500',
        },
        purpose:
            'Historial de los **quebrados (pedidos)** generados desde las programaciones semanales. Aquí se revisa el consolidado de insumos, se agregan productos que no venían en la programación y se exporta el pedido.',
        output: 'Pedido revisado y exportado a Excel para el área de Compras.',
        layout: [
            { zone: 'Indicadores', desc: 'Total Órdenes, Pendientes y Enviadas.' },
            {
                zone: 'Filtros y listado',
                desc: 'Buscar por mina, unidad, comedor o ID; filtros por estado y fechas de generación. Cada orden muestra comedor, periodo y fecha de generación.',
            },
            {
                zone: 'Detalle del pedido',
                desc: 'Información del plan, panel Agregar insumo y tabla Consolidado de Insumos (Quebrados) con el costo estimado total.',
            },
        ],
        tasks: [
            {
                title: 'Revisar una orden',
                steps: [
                    'Use **Buscar** o los filtros (**Mina, Unidad, Café / Comedor, Estado, Generado desde/hasta**) para encontrar la orden.',
                    'Pulse **Ver Detalle**. Verá la mina, unidad, comedor, **Periodo de Consumo** y **Estado del Pedido**. Si es consolidada, indica cuántas programaciones incluye.',
                    'Revise la tabla **Consolidado de Insumos**: insumo, **Cantidad Total** y **Costo Est. (S/.)**, calculado con los precios de la ciudad del comedor.',
                ],
            },
            {
                title: 'Agregar o quitar insumos',
                steps: [
                    'En **Agregar insumo**, busque por nombre o código.',
                    'Escriba la **Cantidad** (en la unidad indicada, ej. Kg.) y, si quiere, un **Costo estimado (S/.)**. Ese costo manual solo se usa cuando el insumo no tiene proveedor activo con precio; si lo tiene, manda el precio del proveedor.',
                    'Pulse **Agregar al pedido**. La fila aparece marcada como **Agregado** (y **Costo manual** si escribió el costo).',
                    'Para retirar una línea use **Quitar del pedido** (pide confirmación).',
                ],
                callout: {
                    kind: 'info',
                    text: 'La etiqueta **Sin precio** indica que el insumo no tiene proveedor activo con precio en la ciudad. Avise a Compras para que lo registren en Proveedores.',
                },
            },
            {
                title: 'Exportar y reportes',
                steps: [
                    'Desde el detalle pulse **Exportar Excel** para obtener el pedido (incluye una pestaña agrupada **Por proveedor**).',
                    'Desde el listado, el menú **Reportes** de cada orden ofrece **Quebrado Semanal (PDF)**, **Requerimiento x Producto (PDF)** y **Orden de Pedido Semanal (Excel)**.',
                    '**Eliminar** borra la orden (pide confirmación). Puede volver a generarla desde Planificación.',
                ],
            },
        ],
        notes: [
            {
                kind: 'warn',
                text: 'Si cambió la programación después de generar la orden, elimine la orden y vuelva a generarla desde Planificación: las órdenes no se recalculan solas.',
            },
        ],
    },
];

const glossary = [
    { term: 'Quebrado', def: 'Receta desglosada de un plato: cada insumo con sus gramos por ración, mermas, costo y calorías.' },
    {
        term: 'Nivel de aplicación',
        def: 'Variante de la receta según el tipo de comensal (Master, Staff, Empleado, Obrero…). Cada nivel tiene sus propias cantidades.',
    },
    {
        term: 'Materia prima / Desecho / Producto final',
        def: 'Peso bruto que se compra, lo que se pierde al limpiar o cocinar, y el peso neto servido.',
    },
    { term: 'Categoría de plato', def: 'Componente del menú (Entrada, Sopa, Fondo, Postre, Bebida…). Une platos con la estructura.' },
    { term: 'Estructura de menú', def: 'Plantilla de un servicio: categorías, % de ración y límites de costo. La más reciente es la vigente.' },
    { term: 'L.Inf / L.Sup', def: 'Límite inferior y superior de costo por categoría. Se usan en el semáforo de Ciclos y Planificación.' },
    { term: 'Ciclo', def: 'Rotación de platos por día para un servicio, sin fechas reales (D1, D2, …).' },
    { term: 'Programación', def: 'Ciclo aplicado a fechas reales de un comedor, con raciones y % de comensales.' },
    {
        term: 'Ciudad de abastecimiento',
        def: 'Ciudad cuyos proveedores activos dan el precio de los insumos de un comedor. Se configura en Lugares.',
    },
    { term: 'Proveedor activo', def: 'Proveedor marcado como activo para un insumo en una ciudad. Es el único que se usa para costear.' },
];

const weekly = [
    {
        day: 'Al iniciar un comedor o servicio',
        items: [
            'Verificar que el comedor tenga ciudad de abastecimiento.',
            'Armar y guardar la estructura de menú del servicio.',
            'Cargar o revisar los quebrados de todos los platos que se usarán.',
        ],
    },
    {
        day: 'Cada nuevo ciclo',
        items: [
            'Crear el ciclo sobre la estructura vigente.',
            'Revisar el semáforo hasta que todo esté en verde.',
            'Comparar con el ciclo anterior para evitar repeticiones.',
            'Exportar con calorías para la revisión nutricional.',
        ],
    },
    {
        day: 'Cada semana',
        items: [
            'Cargar el ciclo en Planificación con las fechas de la semana.',
            'Registrar raciones reales y % de comensales.',
            'Guardar y generar los reportes PDF/Excel.',
            'Generar la Orden de Compra y revisarla en su detalle.',
        ],
    },
];

const faqs = [
    {
        q: 'Un plato muestra "Sin precio" o cuesta S/ 0.00. ¿Qué hago?',
        a: 'Algún insumo no tiene proveedor activo con precio en la ciudad de abastecimiento. Revise el insumo en el quebrado (el indicador de cobertura dice cuál falta) y pida a Compras que lo active en Proveedores. Luego pulse Recalcular costos en el ciclo.',
    },
    {
        q: 'No encuentro el plato al asignarlo en el ciclo.',
        a: 'Revise los filtros de categoría y nivel en Buscar Plato. Si aparece "Sin quebrado", el plato no tiene receta en ese nivel: agréguela en Alimentos.',
    },
    {
        q: 'Los costos del ciclo no cambiaron después de editar la receta.',
        a: 'Los ciclos guardados conservan sus datos. Pulse Recalcular costos para volver a costear con las recetas y precios actuales, y luego Guardar Cambios.',
    },
    {
        q: 'El semáforo muestra todo en gris.',
        a: 'El servicio no tiene estructura o la categoría no tiene límites. Cree la estructura en Estructura de Menú con L.Inf y L.Sup.',
    },
    {
        q: 'Cambié raciones en la programación pero la orden de compra sigue igual.',
        a: 'Las órdenes no se recalculan solas. Elimine la orden en Órdenes de Compra y vuelva a generarla desde Programaciones Guardadas.',
    },
    {
        q: '¿Puedo usar un ciclo de otro comedor?',
        a: 'Sí. En Ciclos → Ajustes busque el ciclo y pulse Copiar: se trae como copia para su servicio y el original no cambia.',
    },
    {
        q: 'No veo algún módulo en el menú lateral.',
        a: 'Cada módulo depende de los permisos de su usuario. Solicite el acceso al administrador o mediante Soporte TI.',
    },
];

// ---------------------------------------------------------------------------
// Índice lateral con resaltado de la sección visible.
// ---------------------------------------------------------------------------
const toc = [
    { id: 'inicio', label: 'Introducción' },
    { id: 'flujo', label: 'Flujo de trabajo' },
    { id: 'conceptos', label: 'Conceptos clave' },
    ...modules.map((m) => ({ id: m.id, label: `${m.step}. ${m.menu}` })),
    { id: 'rutina', label: 'Rutina recomendada' },
    { id: 'faq', label: 'Preguntas frecuentes' },
];

const activeId = ref('inicio');
let observer: IntersectionObserver | null = null;

const goTo = (id: string) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => {
            const visible = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
            if (visible[0]) activeId.value = visible[0].target.id;
        },
        { rootMargin: '-15% 0px -70% 0px' },
    );
    toc.forEach((t) => {
        const el = document.getElementById(t.id);
        if (el) observer?.observe(el);
    });
});

onBeforeUnmount(() => observer?.disconnect());

const calloutStyle = {
    tip: {
        box: 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200',
        icon: Lightbulb,
        label: 'Consejo',
    },
    warn: {
        box: 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200',
        icon: AlertTriangle,
        label: 'Importante',
    },
    info: { box: 'border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200', icon: Sparkles, label: 'Nota' },
};

const printManual = () => window.print();
</script>

<template>
    <Head title="Manual de Nutrición" />
    <AppLayout>
        <div class="manual mx-auto flex w-full max-w-7xl gap-8 p-4 md:p-6">
            <!-- Índice -->
            <aside class="no-print hidden w-56 shrink-0 lg:block">
                <nav class="sticky top-4 space-y-1">
                    <p class="mb-3 flex items-center gap-2 px-3 text-[11px] font-bold tracking-wider text-zinc-400 uppercase">
                        <BookOpen class="h-3.5 w-3.5" /> Contenido
                    </p>
                    <button
                        v-for="item in toc"
                        :key="item.id"
                        type="button"
                        class="block w-full rounded-lg px-3 py-1.5 text-left text-sm transition-colors"
                        :class="
                            activeId === item.id
                                ? 'bg-red-50 font-semibold text-red-700 dark:bg-red-950/50 dark:text-red-300'
                                : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-900 dark:hover:text-zinc-100'
                        "
                        @click="goTo(item.id)"
                    >
                        {{ item.label }}
                    </button>
                    <button
                        type="button"
                        class="mt-4 flex w-full items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-600 hover:bg-zinc-50 dark:border-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-900"
                        @click="printManual"
                    >
                        <Printer class="h-4 w-4" /> Imprimir / PDF
                    </button>
                </nav>
            </aside>

            <main class="min-w-0 flex-1 space-y-16 pb-24">
                <!-- Portada -->
                <section id="inicio" class="scroll-mt-4">
                    <div
                        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-red-800 via-red-900 to-rose-950 p-8 text-white shadow-xl md:p-12"
                    >
                        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-orange-400/20 blur-3xl" />
                        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-rose-400/20 blur-3xl" />
                        <div class="relative">
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide ring-1 ring-white/20"
                            >
                                <BookOpen class="h-3.5 w-3.5" /> Manual de usuario · Área de Nutrición
                            </span>
                            <h1 class="mt-5 max-w-3xl text-3xl leading-tight font-bold md:text-5xl">Del recetario a la orden de compra</h1>
                            <p class="mt-4 max-w-2xl text-base text-white/80 md:text-lg">
                                Guía completa para nutricionistas: cómo registrar quebrados, definir estructuras de menú, armar ciclos, programar la
                                semana de cada comedor y generar los pedidos de insumos.
                            </p>
                            <div class="mt-8 grid max-w-2xl grid-cols-2 gap-3 sm:grid-cols-4">
                                <div
                                    v-for="s in [
                                        { n: '5', l: 'módulos' },
                                        { n: '1', l: 'flujo continuo' },
                                        { n: '5', l: 'reportes' },
                                        { n: 'Ctrl+S', l: 'guardar quebrado' },
                                    ]"
                                    :key="s.l"
                                    class="rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-white/15 backdrop-blur"
                                >
                                    <div class="text-2xl font-bold">{{ s.n }}</div>
                                    <div class="text-xs text-white/70">{{ s.l }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Flujo -->
                <section id="flujo" class="scroll-mt-4">
                    <header class="mb-6">
                        <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Visión general</p>
                        <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-50">El flujo de trabajo</h2>
                        <p class="mt-2 max-w-3xl text-zinc-600 dark:text-zinc-400">
                            Los cinco módulos forman una cadena: cada uno usa lo que produjo el anterior. Si algo falla en un paso (un costo en cero,
                            un plato que no aparece), casi siempre la causa está en un paso previo.
                        </p>
                    </header>
                    <ol class="grid gap-3 md:grid-cols-5">
                        <li v-for="(m, i) in modules" :key="m.id" class="relative">
                            <button
                                type="button"
                                class="group flex h-full w-full flex-col rounded-2xl border border-zinc-200 bg-white p-4 text-left shadow-xs ring-0 transition hover:-translate-y-0.5 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-950"
                                @click="goTo(m.id)"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl" :class="m.accent.chip">
                                        <component :is="m.icon" class="h-5 w-5" />
                                    </span>
                                    <span class="text-xs font-bold text-zinc-300 dark:text-zinc-700">0{{ m.step }}</span>
                                </div>
                                <h3 class="mt-3 text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ m.menu }}</h3>
                                <p class="mt-1 text-xs text-zinc-500">{{ m.output }}</p>
                            </button>
                            <ArrowRight
                                v-if="i < modules.length - 1"
                                class="absolute top-1/2 -right-3 z-10 hidden h-4 w-4 -translate-y-1/2 text-zinc-300 md:block dark:text-zinc-700"
                            />
                        </li>
                    </ol>
                </section>

                <!-- Conceptos -->
                <section id="conceptos" class="scroll-mt-4">
                    <header class="mb-6">
                        <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Antes de empezar</p>
                        <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-50">Conceptos clave</h2>
                    </header>
                    <dl class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="g in glossary"
                            :key="g.term"
                            class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-950"
                        >
                            <dt class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ g.term }}</dt>
                            <dd class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ g.def }}</dd>
                        </div>
                    </dl>
                    <div
                        class="mt-4 flex items-start gap-3 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm text-zinc-700 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300"
                    >
                        <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                        <p>
                            La organización sigue la jerarquía <strong>Mina → Unidad → Comedor → Servicio</strong>. Estructuras, ciclos y
                            programaciones se guardan siempre para un servicio concreto de un comedor, así que verá estos cuatro selectores en casi
                            todas las pantallas.
                        </p>
                    </div>
                </section>

                <!-- Módulos -->
                <section v-for="m in modules" :id="m.id" :key="m.id" class="scroll-mt-4">
                    <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-950">
                        <div class="h-1.5 bg-gradient-to-r" :class="m.accent.bar" />
                        <div class="p-6 md:p-8">
                            <header class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl shadow-sm" :class="m.accent.chip">
                                        <component :is="m.icon" class="h-6 w-6" />
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold tracking-wider uppercase" :class="m.accent.text">
                                            Paso {{ m.step }} de {{ modules.length }}
                                        </p>
                                        <h2 class="text-2xl font-bold text-zinc-900 dark:text-zinc-50">{{ m.title }}</h2>
                                        <p class="mt-1 text-sm text-zinc-500">
                                            Menú lateral: <strong class="text-zinc-700 dark:text-zinc-300">{{ m.menu }}</strong> ·
                                            <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-xs dark:bg-zinc-900">{{ m.href }}</code>
                                        </p>
                                    </div>
                                </div>
                                <Link
                                    :href="m.href"
                                    class="no-print inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold shadow-sm transition hover:opacity-90"
                                    :class="m.accent.chip"
                                >
                                    Abrir módulo <ArrowRight class="h-4 w-4" />
                                </Link>
                            </header>

                            <p class="mt-6 max-w-3xl text-[15px] leading-relaxed text-zinc-700 dark:text-zinc-300">
                                <template v-for="(s, i) in segments(m.purpose)" :key="i">
                                    <strong v-if="s.bold" class="text-zinc-900 dark:text-zinc-100">{{ s.text }}</strong>
                                    <template v-else>{{ s.text }}</template>
                                </template>
                            </p>

                            <!-- Mapa de la pantalla -->
                            <div class="mt-6 rounded-2xl p-4 ring-1" :class="[m.accent.soft, m.accent.ring]">
                                <p class="mb-3 flex items-center gap-2 text-xs font-bold tracking-wider uppercase" :class="m.accent.text">
                                    <ClipboardList class="h-3.5 w-3.5" /> Qué verá en la pantalla
                                </p>
                                <div class="grid gap-3 md:grid-cols-3">
                                    <div v-for="(z, zi) in m.layout" :key="z.zone" class="rounded-xl bg-white/80 p-3 dark:bg-zinc-950/60">
                                        <p class="flex items-center gap-2 text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                                            <span
                                                class="flex h-5 w-5 items-center justify-center rounded-md text-[10px] font-bold"
                                                :class="m.accent.chip"
                                                >{{ String.fromCharCode(65 + zi) }}</span
                                            >
                                            {{ z.zone }}
                                        </p>
                                        <p class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400">{{ z.desc }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tareas -->
                            <div class="mt-8 space-y-6">
                                <article
                                    v-for="(t, ti) in m.tasks"
                                    :key="t.title"
                                    class="rounded-2xl border border-zinc-200 p-5 dark:border-zinc-800"
                                >
                                    <h3 class="flex items-center gap-2 text-base font-semibold text-zinc-900 dark:text-zinc-100">
                                        <ListChecks class="h-4 w-4" :class="m.accent.text" />
                                        <span class="text-zinc-400">{{ m.step }}.{{ ti + 1 }}</span> {{ t.title }}
                                    </h3>
                                    <ol class="mt-4 space-y-3">
                                        <li v-for="(step, si) in t.steps" :key="si" class="flex gap-3">
                                            <span
                                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold ring-1"
                                                :class="[m.accent.soft, m.accent.text, m.accent.ring]"
                                                >{{ si + 1 }}</span
                                            >
                                            <p class="text-sm leading-relaxed text-zinc-700 dark:text-zinc-300">
                                                <template v-for="(s, i) in segments(step)" :key="i">
                                                    <strong v-if="s.bold" class="font-semibold text-zinc-900 dark:text-zinc-100">{{ s.text }}</strong>
                                                    <template v-else>{{ s.text }}</template>
                                                </template>
                                            </p>
                                        </li>
                                    </ol>
                                    <div
                                        v-if="t.callout"
                                        class="mt-4 flex gap-3 rounded-xl border p-3 text-sm"
                                        :class="calloutStyle[t.callout.kind].box"
                                    >
                                        <component :is="calloutStyle[t.callout.kind].icon" class="mt-0.5 h-4 w-4 shrink-0" />
                                        <p>
                                            <span class="font-bold">{{ calloutStyle[t.callout.kind].label }}: </span>
                                            <template v-for="(s, i) in segments(t.callout.text)" :key="i">
                                                <strong v-if="s.bold">{{ s.text }}</strong>
                                                <template v-else>{{ s.text }}</template>
                                            </template>
                                        </p>
                                    </div>
                                </article>
                            </div>

                            <!-- Tabla de referencia -->
                            <div v-if="m.columns" class="mt-8">
                                <h3 class="mb-3 text-sm font-bold tracking-wider text-zinc-500 uppercase">{{ m.columns.title }}</h3>
                                <div class="overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800">
                                    <div
                                        v-for="(c, ci) in m.columns.items"
                                        :key="c.name"
                                        class="grid grid-cols-1 gap-1 px-4 py-3 text-sm sm:grid-cols-[14rem_1fr] sm:gap-4"
                                        :class="ci % 2 ? 'bg-zinc-50/70 dark:bg-zinc-900/40' : ''"
                                    >
                                        <span class="flex items-center gap-2 font-semibold text-zinc-900 dark:text-zinc-100">
                                            <span
                                                v-if="/Verde|Amarillo|Ámbar|Rojo|Gris/.test(c.name)"
                                                class="h-2.5 w-2.5 rounded-full"
                                                :class="{
                                                    'bg-green-500': c.name.startsWith('Verde'),
                                                    'bg-yellow-400': c.name.startsWith('Amarillo'),
                                                    'bg-amber-500': c.name.startsWith('Ámbar'),
                                                    'bg-red-500': c.name.startsWith('Rojo'),
                                                    'bg-slate-300': c.name.startsWith('Gris'),
                                                }"
                                            />
                                            <FileSpreadsheet v-else-if="/PDF|Excel|Reporte/.test(c.name)" class="h-3.5 w-3.5 text-zinc-400" />
                                            {{ c.name }}
                                        </span>
                                        <span class="text-zinc-600 dark:text-zinc-400">{{ c.desc }}</span>
                                    </div>
                                </div>
                            </div>

                            <div
                                v-for="(n, ni) in m.notes"
                                :key="ni"
                                class="mt-4 flex gap-3 rounded-xl border p-3 text-sm"
                                :class="calloutStyle[n.kind].box"
                            >
                                <component :is="calloutStyle[n.kind].icon" class="mt-0.5 h-4 w-4 shrink-0" />
                                <p>
                                    <span class="font-bold">{{ calloutStyle[n.kind].label }}: </span>{{ n.text }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Rutina -->
                <section id="rutina" class="scroll-mt-4">
                    <header class="mb-6">
                        <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Buenas prácticas</p>
                        <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-50">Rutina recomendada</h2>
                    </header>
                    <div class="grid gap-4 md:grid-cols-3">
                        <div
                            v-for="w in weekly"
                            :key="w.day"
                            class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-950"
                        >
                            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ w.day }}</h3>
                            <ul class="mt-3 space-y-2">
                                <li v-for="it in w.items" :key="it" class="flex gap-2 text-sm text-zinc-600 dark:text-zinc-400">
                                    <CheckCircle2 class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" /> {{ it }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div
                        class="mt-4 flex items-center gap-3 rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm text-zinc-700 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300"
                    >
                        <Keyboard class="h-4 w-4 shrink-0 text-red-600" />
                        <p>
                            Atajos: <kbd class="rounded border bg-white px-1.5 py-0.5 text-xs dark:bg-zinc-950">Ctrl</kbd> +
                            <kbd class="rounded border bg-white px-1.5 py-0.5 text-xs dark:bg-zinc-950">S</kbd> guarda el quebrado abierto ·
                            <kbd class="rounded border bg-white px-1.5 py-0.5 text-xs dark:bg-zinc-950">Esc</kbd> cierra el buscador de ingredientes.
                        </p>
                    </div>
                </section>

                <!-- FAQ -->
                <section id="faq" class="scroll-mt-4">
                    <header class="mb-6">
                        <p class="text-xs font-bold tracking-wider text-red-600 uppercase">Solución de problemas</p>
                        <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-50">Preguntas frecuentes</h2>
                    </header>
                    <div class="space-y-2">
                        <details
                            v-for="f in faqs"
                            :key="f.q"
                            class="group rounded-2xl border border-zinc-200 bg-white px-5 py-4 dark:border-zinc-800 dark:bg-zinc-950"
                        >
                            <summary class="flex cursor-pointer list-none items-center gap-3 text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                                <HelpCircle class="h-4 w-4 shrink-0 text-red-600" />
                                <span class="flex-1">{{ f.q }}</span>
                                <span class="text-zinc-400 transition group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-3 pl-7 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">{{ f.a }}</p>
                        </details>
                    </div>
                    <p class="mt-6 text-sm text-zinc-500">
                        ¿No encontró la respuesta? Registre una incidencia en
                        <Link href="/soporte" class="font-semibold text-red-600 hover:underline">Soporte TI</Link>.
                    </p>
                </section>
            </main>
        </div>
    </AppLayout>
</template>

<style scoped>
@media print {
    .no-print {
        display: none !important;
    }
    .manual section {
        break-inside: avoid-page;
    }
    .manual details > p {
        display: block;
    }
}
</style>
