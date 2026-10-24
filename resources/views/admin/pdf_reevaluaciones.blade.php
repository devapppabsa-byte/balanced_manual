<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reevaluaciones de proveedores</title>
    <style>
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 10px; color: #333; }
        .header { border-bottom: 3px solid #3b71ca; padding-bottom: 8px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 16px; color: #3b71ca; }
        .header small { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.report thead th {
            background: #3b71ca; color: #fff; text-align: left;
            padding: 5px 6px; font-size: 8.5px; text-transform: uppercase;
        }
        table.report tbody td { padding: 5px 6px; border-bottom: 1px solid #ddd; font-size: 9px; }
        tr:nth-child(even) tbody td { background: #f5f7fb; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 8px; font-size: 8px; font-weight: bold; }
        .aprobado { background: #d1e7dd; color: #0f5132; }
        .condicionado { background: #fff3cd; color: #664d03; }
        .no_aprobado { background: #f8d7da; color: #842029; }
        .total { font-weight: bold; }
        .filtros { margin-top: 6px; font-size: 8.5px; color: #444; }
        .filtros span { display: inline-block; margin-right: 10px; }
        .filtros b { color: #3b71ca; }
        .footer { margin-top: 16px; font-size: 8.5px; color: #888; text-align: center; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Reporte de reevaluaciones de proveedores</h1>
        <small>Generado el {{ now()->format('d/m/Y H:i') }} · Total de registros: {{ $reevaluaciones->count() }}</small>
        <div class="filtros">
            <span><b>Filtros aplicados:</b></span>
            @foreach ($resumenFiltros as $etiqueta => $valor)
                <span><b>{{ $etiqueta }}:</b> {{ $valor }}</span>
            @endforeach
        </div>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Proveedor</th>
                <th>Formato</th>
                <th>Código</th>
                <th>Evaluó</th>
                <th>Planta</th>
                <th>Departamento</th>
                <th>Categoría</th>
                <th>Firma</th>
                <th>Calificación</th>
                <th>Dictamen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reevaluaciones as $r)
                <tr>
                    <td>{{ $r->fecha_evaluacion->format('d/m/Y') }}</td>
                    <td>{{ $r->proveedor_nombre }}</td>
                    <td>{{ $r->formato->nombre }}</td>
                    <td>{{ $r->formato->codigo }}</td>
                    <td>{{ $r->user->name ?? '—' }}</td>
                    <td>{{ $r->user?->departamento?->planta ?? '—' }}</td>
                    <td>{{ $r->user?->departamento?->nombre ?? '—' }}</td>
                    <td>{{ $r->proveedor?->categoria?->nombre ?? 'Sin categoría' }}</td>
                    <td>{{ $r->firma ?? '—' }}</td>
                    <td class="total">{{ $r->calificacion_total }}</td>
                    <td><span class="badge {{ $r->dictamen }}">{{ ucfirst($r->dictamen) }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="page-break"></div>

    <div class="header">
        <h1>Promedio de calificación por proveedor</h1>
        <small>Calculado sobre los {{ $reevaluaciones->count() }} registros consultados con los filtros aplicados</small>
    </div>

    <table class="report">
        <thead>
            <tr>
                <th>Proveedor</th>
                <th>Formato</th>
                <th>Evaluaciones</th>
                <th>Promedio</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($porProveedor as $p)
                <tr>
                    <td>{{ $p['proveedor'] }}</td>
                    <td>{{ $p['formato'] }}</td>
                    <td>{{ $p['conteo'] }}</td>
                    <td class="total">{{ $p['promedio'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Sin datos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Reporte generado automáticamente por el sistema de evaluación de proveedores.
    </div>

</body>
</html>