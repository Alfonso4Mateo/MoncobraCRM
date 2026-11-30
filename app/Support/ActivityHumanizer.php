<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;
use Throwable;

class ActivityHumanizer
{
    private const RELACIONES = [
        'proyecto_id' => ['App\Models\Proyecto', 'nombre'],
        'id_cliente' => ['App\Models\Cliente', 'empresa_nombre'],
        'cliente_id' => ['App\Models\Cliente', 'empresa_nombre'],
        'presupuesto_id' => ['App\Models\Presupuesto', 'numero'],
        'pedido_id' => ['App\Models\PedidoCliente', 'numero_pedido'],
        'pedido_cliente_id' => ['App\Models\PedidoCliente', 'numero_pedido'],
        'albaran_id' => ['App\Models\AlbaranCliente', 'numero'],
        'albaran_cliente_id' => ['App\Models\AlbaranCliente', 'numero'],
        'bolsa_id' => ['App\Models\Bolsa', 'numero'],
        'bolsa_origen_id' => ['App\Models\Bolsa', 'numero'],
        'linea_id' => ['App\Models\LineaBolsa', 'descripcion'],
        'linea_bolsa_id' => ['App\Models\LineaBolsa', 'descripcion'],
        'articulo_id' => ['App\Models\Articulo', 'descripcion'],
        'inventario_id' => ['App\Models\Inventario', ['codigo', 'descripcion']],
        'inventario_variante_id' => ['App\Models\InventarioVariante', ['codigo', 'nombre']],
        'user_id' => ['App\Models\User', 'name'],
        'usuario_id' => ['App\Models\User', 'name'],
        'created_by' => ['App\Models\User', 'name'],
        'updated_by' => ['App\Models\User', 'name'],
        'responsable_id' => ['App\Models\User', 'name'],
        'personal_id' => ['App\Models\Personal', ['name', 'apellido']],
        'puesto_trabajo_id' => ['App\Models\PuestoTrabajo', 'nombre'],
        'puesto_id' => ['App\Models\Puesto', 'nombre'],
        'departamento_id' => ['App\Models\Departamento', 'nombre'],
        'ubicacion_id' => ['App\Models\Ubicacion', 'nombre'],
        'familia_id' => ['App\Models\FamiliaHerramienta', 'nombre'],
        'almacen_id' => ['App\Models\Almacen', 'nombre'],
        'almacen_origen_id' => ['App\Models\Almacen', 'nombre'],
        'almacen_destino_id' => ['App\Models\Almacen', 'nombre'],
        'categoria_id' => ['App\Models\Categoria', 'nombre'],
        'qr_carpeta_id' => ['App\Models\QrCarpeta', 'nombre'],
        'carpeta_id' => ['App\Models\QrCarpeta', 'nombre'],
        'curso_id' => ['App\Models\Curso', 'nombre'],
        'epi_id' => ['App\Models\Epi', 'nombre'],
    ];

    private const FIELD_LABELS = [
        'id_cliente' => 'Cliente',
        'cliente_id' => 'Cliente',
        'proyecto_id' => 'Proyecto / Delegación',
        'presupuesto_id' => 'Presupuesto origen',
        'pedido_id' => 'Pedido',
        'pedido_cliente_id' => 'Pedido',
        'numero_pedido' => 'Nº de pedido',
        'referencia_manual' => 'Ref. pedido cliente',
        'albaran_id' => 'Albarán',
        'albaran_cliente_id' => 'Albarán',
        'bolsa_id' => 'Bolsa global',
        'bolsa_origen_id' => 'Bolsa global',
        'bolsa' => 'Modo bolsa',
        'bolsa_texto' => 'Texto de bolsa',
        'linea_id' => 'Línea de bolsa',
        'linea_bolsa_id' => 'Línea de bolsa',
        'ot' => 'Centro de Coste (CC)',
        'fecha_pedido' => 'Fecha del pedido',
        'fecha' => 'Fecha',
        'estado' => 'Estado',
        'total' => 'Importe total',
        'importe' => 'Importe',
        'importe_imputado' => 'Importe imputado',
        'importe_asignado' => 'Importe asignado',
        'importe_objetivo' => 'Importe objetivo',
        'precio_unitario' => 'Precio unitario',
        'cantidad' => 'Cantidad',
        'medida' => 'Unidad de medida',
        'unidad' => 'Unidad de medida',
        'unidad_medida' => 'Unidad de medida',
        'margen' => 'Margen (%)',
        'lista_articulos' => 'Líneas / Artículos',
        'archivo_pdf' => 'Documento adjunto',
        'archivo_documento' => 'Documento adjunto',
        'archivo_diploma' => 'Diploma adjunto',
        'file_path' => 'Archivo PDF archivado',
        'ruta_archivo' => 'Documento adjunto',
        'empresa_nombre' => 'Empresa',
        'personal_id' => 'Trabajador',
        'curso_id' => 'Curso formativo',
        'epi_id' => 'Equipo EPI',
        'puesto_id' => 'Perfil formativo (Puesto)',
        'inventario_id' => 'Artículo de almacén',
        'inventario_variante_id' => 'Familia de almacén (Tallas)',
        'inventario_articulo_id' => 'Referencia de almacén',
        'meses_validez' => 'Validez (meses)',
        'dias_aviso_previo' => 'Días de aviso previo',
        'fecha_realizacion' => 'Fecha de realización',
        'apto' => 'Calificación Apto',
        'descripcion_aptitud' => 'Observaciones / Aptitud',
        'prl_revisado' => 'Revisión PRL confirmada',
        'fecha_reactivacion' => 'Fecha de reactivación',
        'codigo_iso' => 'Código documento ISO',
        'revision' => 'Revisión oficial',
        'fecha_emision' => 'Fecha de emisión',
        'marco_prl' => 'Normativa PRL',
        'sello_prevencion' => 'Sello Prevención SST',
        'sello_delegacion' => 'Sello Delegación',
        'dpto_prevencion' => 'Dpto. Prevención',
        'dpto_delegacion' => 'Dpto. Delegación',
        'epis_snapshot' => 'Dotación de EPIs homologada',
        'es_vigente' => 'Revisión vigente oficial',
        'user_id' => 'Usuario',
        'usuario_id' => 'Usuario',
        'created_by' => 'Creado por',
        'updated_by' => 'Modificado por',
        'responsable_id' => 'Responsable',
        'ubicacion_id' => 'Ubicación',
        'departamento_id' => 'Departamento',
        'familia_id' => 'Familia',
        'almacen_id' => 'Almacén',
        'qr_carpeta_id' => 'Carpeta',
        'carpeta_id' => 'Carpeta',
        'permissions' => 'Permisos',
        'facturado' => 'Facturado',
        'bloqueado' => 'Bloqueado',
        'activo' => 'Activo',
        'tipo_bolsa' => 'Tipo de bolsa',
        'numero_referencia' => 'Nº de referencia',
        'titulo' => 'Título',
        'nombre' => 'Nombre',
        'categoria' => 'Categoría',
        'descripcion' => 'Descripción',
        'email' => 'Correo electrónico',
        'con_portada' => 'Portada',
        'descripcion_general' => 'Descripción general',
        'validez_oferta' => 'Validez de la oferta',
        'exclusiones' => 'Exclusiones',
        'solicitante' => 'Solicitante',
        'destinatario' => 'Destinatario',
        'documento' => 'Tipo de documento',
        'numero' => 'Número',
        'numero_correlativo' => 'Correlativo',
        'parent_id' => 'Presupuesto padre',
    ];

    private const BOOLEAN_FIELDS = [
        'bolsa', 'facturado', 'bloqueado', 'activo', 'es_abierta',
        'apto', 'prl_revisado', 'es_vigente', 'es_obligatorio', 'con_portada',
    ];
    private const MONEY_FIELDS = ['total', 'importe', 'importe_imputado', 'precio_unitario', 'importe_asignado', 'importe_objetivo'];

    public static function fieldLabel(string $field): string
    {
        if (isset(self::FIELD_LABELS[$field])) {
            return self::FIELD_LABELS[$field];
        }

        $label = preg_replace('/(^id_|_id$)/', '', $field) ?? $field;

        return ucfirst(str_replace('_', ' ', $label));
    }

    public static function resolveRelationsForActivities(iterable $activities): array
    {
        $ids = [];

        foreach ($activities as $activity) {
            $properties = $activity->properties?->toArray() ?? [];
            foreach (['attributes', 'old'] as $block) {
                foreach (($properties[$block] ?? []) as $field => $value) {
                    if (isset(self::RELACIONES[$field]) && is_scalar($value) && $value !== '') {
                        $ids[$field][] = $value;
                    }
                }
            }
        }

        $resolved = [];
        foreach ($ids as $field => $values) {
            [$class, $columns] = self::RELACIONES[$field];
            if (!class_exists($class)) {
                continue;
            }

            try {
                $model = new $class();
                $availableColumns = array_values(array_filter(
                    (array) $columns,
                    fn (string $column): bool => Schema::hasColumn($model->getTable(), $column)
                        || array_key_exists($column, $model->getAttributes())
                        || in_array($column, $model->getFillable(), true)
                ));
                if ($availableColumns === [] && $class === 'App\Models\Personal') {
                    $availableColumns = array_values(array_filter(
                        ['name', 'apellido'],
                        fn (string $column): bool => Schema::hasColumn($model->getTable(), $column)
                            || array_key_exists($column, $model->getAttributes())
                            || in_array($column, $model->getFillable(), true)
                    ));
                }
                if ($availableColumns === []) {
                    continue;
                }

                $query = in_array(SoftDeletes::class, class_uses_recursive($class), true)
                    ? $class::withTrashed()
                    : $class::query();
                $records = $query->whereIn($model->getKeyName(), array_unique($values))->get();

                foreach ($records as $record) {
                    $name = self::modelDisplayName($record, $availableColumns);
                    if ($name !== '') {
                        $resolved[$field][(string) $record->getKey()] = $name;
                    }
                }
            } catch (Throwable) {
                continue;
            }
        }

        return $resolved;
    }

    public static function formatValue(string $field, mixed $val, array $relaciones = []): string
    {
        if ($val === null || $val === '') {
            return 'Vacío';
        }

        // INTERCEPTOR DE FECHAS ISO (Como 2026-10-18T22:00:00.000000Z)
        if (is_string($val) && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $val)) {
            try {
                return \Illuminate\Support\Carbon::parse($val)
                    ->timezone('Europe/Madrid')
                    ->format('d/m/Y H:i');
            } catch (\Exception) {
            }
        }

        if (in_array($field, self::BOOLEAN_FIELDS, true) || is_bool($val)) {
            return (bool) $val ? 'Sí' : 'No';
        }
        if (is_scalar($val) && isset($relaciones[$field][(string) $val])) {
            return (string) $relaciones[$field][(string) $val];
        }
        if (in_array($field, ['archivo_pdf', 'archivo_documento', 'archivo_diploma', 'file_path', 'ruta_archivo'], true)) {
            return basename((string) $val);
        }
        if (in_array($field, self::MONEY_FIELDS, true) && is_numeric($val)) {
            return number_format((float) $val, 2, ',', '.') . ' €';
        }
        if ($field === 'estado') {
            return ucfirst(str_replace('_', ' ', (string) $val));
        }
        if (is_array($val)) {
            return self::formatLineItem($val);
        }

        return (string) $val;
    }

    public static function formatLineItem(mixed $item): string
    {
        if (!is_array($item)) {
            return self::formatValue('', $item);
        }

        // Si es un ítem de dotación EPI (no tiene importes económicos)
        if (!array_key_exists('precio_unitario', $item) && !array_key_exists('precio', $item) && !array_key_exists('total', $item)) {
            $nombre = $item['nombre'] ?? $item['descripcion'] ?? 'Ítem';
            $cantidad = $item['cantidad'] ?? 1;
            $cat = !empty($item['categoria']) ? " [{$item['categoria']}]" : '';

            return "• {$nombre}{$cat} — Dotación: {$cantidad} " . ((int) $cantidad === 1 ? 'ud.' : 'uds.');
        }

        $description = (string) ($item['descripcion'] ?? $item['nombre'] ?? 'Artículo');
        $quantity = (float) ($item['cantidad'] ?? 1);
        $unit = (string) ($item['medida'] ?? $item['unidad'] ?? 'und');
        $priceUnit = (float) ($item['precio_unitario'] ?? $item['precio'] ?? 0);
        $margin = (float) ($item['margen'] ?? 0);
        $priceWithMargin = array_key_exists('precio_con_margen', $item)
            ? (float) $item['precio_con_margen']
            : round($priceUnit * (1 + $margin / 100), 2);
        $total = array_key_exists('total', $item)
            ? (float) $item['total']
            : round($quantity * $priceWithMargin, 2);

        $quantityText = number_format($quantity, 2, ',', '.');
        $priceText = number_format($priceUnit, 2, ',', '.');
        $marginText = number_format($margin, 2, ',', '.');
        $priceWithMarginText = number_format($priceWithMargin, 2, ',', '.');
        $totalText = number_format($total, 2, ',', '.');

        return "• {$description} — Cant: {$quantityText} {$unit} × {$priceText} € (Margen: {$marginText}%, P. final: {$priceWithMarginText} €) = {$totalText} €";
    }

    public static function summarizeImputacionesChanges(mixed $oldItems, mixed $newItems): string
    {
        $decode = static function (mixed $items): array {
            if (is_string($items)) {
                $items = json_decode($items, true);
            }

            return is_array($items) ? $items : [];
        };

        $index = static function (array $items): array {
            $indexed = [];
            foreach ($items as $i => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $key = (string) ($item['bolsa_id'] ?? $item['pedido_id'] ?? $i);
                $indexed[$key] = $item;
            }

            return $indexed;
        };

        $old = $index($decode($oldItems));
        $new = $index($decode($newItems));
        $cambios = [];

        $formatItem = static function (array $item): string {
            if (isset($item['pedido_id']) || isset($item['pedido_nombre'])) {
                $nombre = e((string) ($item['pedido_nombre'] ?? ('Pedido #' . ($item['pedido_id'] ?? '?'))));
                $importe = number_format((float) ($item['importe_imputado'] ?? 0), 2, ',', '.');

                return "<strong>{$nombre}</strong> — <strong>{$importe} €</strong>";
            }

            $nombre = e((string) ($item['bolsa_nombre'] ?? ('Bolsa #' . ($item['bolsa_id'] ?? '?'))));
            $tipo = e((string) ($item['tipo_bolsa'] ?? 'GENERAL'));
            $importe = number_format((float) ($item['importe_imputado'] ?? 0), 2, ',', '.');

            return "<strong>{$nombre}</strong> ({$tipo}) — <strong>{$importe} €</strong>";
        };

        foreach (array_diff_key($new, $old) as $item) {
            $cambios[] = '➕ Añadida: ' . $formatItem($item);
        }

        foreach (array_diff_key($old, $new) as $item) {
            $cambios[] = '❌ Eliminada: ' . $formatItem($item);
        }

        foreach (array_intersect_key($new, $old) as $key => $newItem) {
            $oldItem = $old[$key];
            $oldImporte = round((float) ($oldItem['importe_imputado'] ?? 0), 2);
            $newImporte = round((float) ($newItem['importe_imputado'] ?? 0), 2);

            if ($oldImporte !== $newImporte) {
                $oldTxt = number_format($oldImporte, 2, ',', '.');
                $newTxt = number_format($newImporte, 2, ',', '.');
                if (isset($newItem['pedido_id']) || isset($newItem['pedido_nombre'])) {
                    $nombre = e((string) ($newItem['pedido_nombre'] ?? ('Pedido #' . ($newItem['pedido_id'] ?? '?'))));
                    $cambios[] = "✏️ Modificada: <strong>{$nombre}</strong> — {$oldTxt} € → <strong>{$newTxt} €</strong>";
                } else {
                    $nombre = e((string) ($newItem['bolsa_nombre'] ?? ('Bolsa #' . ($newItem['bolsa_id'] ?? '?'))));
                    $tipo = e((string) ($newItem['tipo_bolsa'] ?? 'GENERAL'));
                    $cambios[] = "✏️ Modificada: <strong>{$nombre}</strong> ({$tipo}) — {$oldTxt} € → <strong>{$newTxt} €</strong>";
                }
            }
        }

        return implode('<br>', $cambios);
    }

    public static function summarizeLineChanges(mixed $oldLines, mixed $newLines): string
    {
        $decodeLines = static function (mixed $lines): array {
            if (is_string($lines)) {
                $lines = json_decode($lines, true);
            }

            return is_array($lines) ? $lines : [];
        };
        $indexLines = static function (array $lines): array {
            $indexed = [];
            foreach ($lines as $index => $line) {
                if (!is_array($line)) {
                    continue;
                }

                $key = $line['uid'] ?? $line['descripcion'] ?? $index;
                $indexed[(string) $key] = $line;
            }

            return $indexed;
        };

        $old = $indexLines($decodeLines($oldLines));
        $new = $indexLines($decodeLines($newLines));
        $cambios = [];

        foreach (array_diff_key($new, $old) as $item) {
            $cambios[] = '➕ Añadido: ' . e(self::formatLineItem($item));
        }
        foreach (array_diff_key($old, $new) as $item) {
            $cambios[] = '❌ Eliminado: ' . e(self::formatLineItem($item));
        }
        foreach (array_intersect_key($new, $old) as $key => $newItem) {
            $oldItem = $old[$key];
            $subcambios = [];

            $cantidadOld = (float) ($oldItem['cantidad'] ?? 0);
            $cantidadNew = (float) ($newItem['cantidad'] ?? 0);
            if ($cantidadOld !== $cantidadNew) {
                $subcambios[] = 'Cant: ' . number_format($cantidadOld, 2, ',', '.')
                    . ' → ' . number_format($cantidadNew, 2, ',', '.');
            }

            $medidaOld = (string) ($oldItem['medida'] ?? $oldItem['unidad'] ?? '');
            $medidaNew = (string) ($newItem['medida'] ?? $newItem['unidad'] ?? '');
            if ($medidaOld !== $medidaNew) {
                $subcambios[] = 'Medida: ' . e($medidaOld ?: 'Vacío')
                    . ' → ' . e($medidaNew ?: 'Vacío');
            }

            $precioOld = (float) ($oldItem['precio_unitario'] ?? 0);
            $precioNew = (float) ($newItem['precio_unitario'] ?? 0);
            if ($precioOld !== $precioNew) {
                $subcambios[] = 'P. unit: ' . number_format($precioOld, 2, ',', '.')
                    . ' € → ' . number_format($precioNew, 2, ',', '.') . ' €';
            }

            $margenOld = (float) ($oldItem['margen'] ?? 0);
            $margenNew = (float) ($newItem['margen'] ?? 0);
            if ($margenOld !== $margenNew) {
                $subcambios[] = 'Margen: ' . number_format($margenOld, 2, ',', '.') . '%'
                    . ' → ' . number_format($margenNew, 2, ',', '.') . '%';
            }

            $precioConMargenOld = array_key_exists('precio_con_margen', $oldItem)
                ? (float) $oldItem['precio_con_margen']
                : round($precioOld * (1 + $margenOld / 100), 2);
            $precioConMargenNew = array_key_exists('precio_con_margen', $newItem)
                ? (float) $newItem['precio_con_margen']
                : round($precioNew * (1 + $margenNew / 100), 2);
            if ($precioConMargenOld !== $precioConMargenNew) {
                $subcambios[] = 'P. final: ' . number_format($precioConMargenOld, 2, ',', '.')
                    . ' € → ' . number_format($precioConMargenNew, 2, ',', '.') . ' €';
            }

            $totalOld = array_key_exists('total', $oldItem)
                ? (float) $oldItem['total']
                : round($cantidadOld * $precioConMargenOld, 2);
            $totalNew = array_key_exists('total', $newItem)
                ? (float) $newItem['total']
                : round($cantidadNew * $precioConMargenNew, 2);
            if ($totalOld !== $totalNew) {
                $subcambios[] = 'Total: ' . number_format($totalOld, 2, ',', '.')
                    . ' € → ' . number_format($totalNew, 2, ',', '.') . ' €';
            }

            if ($subcambios !== []) {
                $descripcion = e((string) ($newItem['descripcion'] ?? $newItem['nombre'] ?? 'Artículo'));
                $cambios[] = '✏️ Modificado: ' . $descripcion . ' — ' . implode(' · ', $subcambios);
            }
        }

        return implode('<br>', $cambios);
    }

    public static function resolveSubjectReference(Activity $activity, array $relaciones = []): string
    {
        $properties = $activity->properties?->toArray() ?? [];
        $reference = trim((string) ($properties['reference_name'] ?? ''));
        if ($reference !== '' && !preg_match('/\bID\s*[:#]/i', $reference) && !str_contains($reference, 'Sin referencia')) {
            return $reference;
        }

        if ($activity->subject instanceof Model) {
            $reference = self::modelDisplayName($activity->subject, [
                'numero_pedido', 'numero', 'empresa_nombre', 'titulo', 'nombre',
                'descripcion', 'referencia_manual', 'name', 'email', 'apellido',
            ]);
            if ($reference !== '') {
                return $reference;
            }
        }

        foreach (['attributes', 'old'] as $block) {
            foreach (['numero_pedido', 'numero', 'empresa_nombre', 'titulo', 'nombre', 'descripcion', 'referencia_manual', 'name', 'email'] as $field) {
                $value = $properties[$block][$field] ?? null;
                if (is_scalar($value) && trim((string) $value) !== '') {
                    return trim((string) $value);
                }
            }
        }

        return 'Registro de ' . self::moduleLabel($activity->subject_type);
    }

    private static function modelDisplayName(Model $model, array $columns): string
    {
        $values = [];
        foreach ($columns as $column) {
            $value = $model->getAttribute($column);
            if (is_scalar($value) && trim((string) $value) !== '') {
                $values[] = trim((string) $value);
            }
        }

        return trim(implode(' ', array_unique($values)));
    }

    private static function moduleLabel(?string $subjectType): string
    {
        $name = class_basename((string) $subjectType);
        $labels = [
            'AlbaranCliente' => 'Albarán de cliente',
            'Articulo' => 'artículo',
            'Cliente' => 'cliente',
            'Curso' => 'curso formativo',
            'Documento' => 'documento',
            'Epi' => 'equipo EPI',
            'PedidoCliente' => 'pedido',
            'Bolsa' => 'bolsa global',
            'LineaBolsa' => 'línea de bolsa',
            'PersonalCurso' => 'formación de trabajador',
            'Presupuesto' => 'presupuesto',
            'Proyecto' => 'proyecto',
            'Puesto' => 'perfil formativo',
            'PuestoEpiDocumento' => 'ficha técnica de EPIs',
        ];

        return $labels[$name] ?? strtolower(preg_replace('/(?<!^)[A-Z]/', ' $0', $name) ?: 'registro');
    }
}