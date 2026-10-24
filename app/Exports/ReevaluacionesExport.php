<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReevaluacionesExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected $reevaluaciones;
    protected $porProveedor;
    protected $resumenFiltros;
    protected $generadoEn;
    protected $total;

    public function __construct($reevaluaciones, $porProveedor = [], $resumenFiltros = [], $generadoEn = null, $total = null)
    {
        $this->reevaluaciones = $reevaluaciones;
        $this->porProveedor = $porProveedor;
        $this->resumenFiltros = $resumenFiltros;
        $this->generadoEn = $generadoEn ?? now();
        $this->total = $total ?? $reevaluaciones->count();
    }

    public function array(): array
    {
        $rows = [];

        $cadenaFiltros = collect($this->resumenFiltros)
            ->map(fn ($valor, $etiqueta) => "{$etiqueta}: {$valor}")
            ->implode(' | ');

        $rows[] = ['Reporte de reevaluaciones de proveedores'];
        $rows[] = ['Generado el ' . $this->generadoEn->format('d/m/Y H:i') . ' · Total de registros: ' . $this->total];
        $rows[] = ['Filtros: ' . $cadenaFiltros];
        $rows[] = [];

        $rows[] = [
            'Fecha',
            'Proveedor',
            'Formato',
            'Código',
            'Versión',
            'Evaluó',
            'Departamento',
            'Planta',
            'Categoría',
            'Calificación',
            'Dictamen',
        ];

        foreach ($this->reevaluaciones as $reevaluacion) {
            $rows[] = [
                $reevaluacion->fecha_evaluacion ? $reevaluacion->fecha_evaluacion->format('d/m/Y') : '',
                $reevaluacion->proveedor_nombre,
                $reevaluacion->formato->nombre ?? '',
                $reevaluacion->formato->codigo ?? '',
                $reevaluacion->formato->version ?? '',
                $reevaluacion->user->name ?? '',
                $reevaluacion->user->departamento->nombre ?? '',
                $reevaluacion->user->departamento->planta ?? '',
                $reevaluacion->proveedor->categoria->nombre ?? 'Sin categoría',
                $reevaluacion->calificacion_total,
                ucfirst($reevaluacion->dictamen ?? ''),
            ];
        }

        $rows[] = [];
        $rows[] = ['Promedio de calificación por proveedor'];
        $rows[] = ['Proveedor', 'Formato', 'Evaluaciones', 'Promedio'];

        foreach ($this->porProveedor as $resumen) {
            $rows[] = [
                $resumen['proveedor'],
                $resumen['formato'],
                $resumen['conteo'],
                $resumen['promedio'],
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $filaEncabezadoTabla = 5;
        $filaTituloPromedio = $filaEncabezadoTabla + $this->total + 2;
        $filaEncabezadoPromedio = $filaTituloPromedio + 1;

        return [
            1 => ['font' => ['bold' => true]],
            $filaEncabezadoTabla => ['font' => ['bold' => true]],
            $filaTituloPromedio => ['font' => ['bold' => true]],
            $filaEncabezadoPromedio => ['font' => ['bold' => true]],
        ];
    }
}
