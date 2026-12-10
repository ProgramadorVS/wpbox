<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceReportExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    private array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function title(): string
    {
        return 'Asistencias';
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Día',
            'No. Empleado',
            'Empleado',
            'Turno',
            'Horario Programado',
            'Entrada',
            'Salida',
            'Estatus General',
            'Estatus Entrada',
            'Estatus Salida',
            'Min. Retardo',
            'Horas Trabajadas',
            'Regularizado',
            'Motivo / Excepción',
            'IP Entrada',
            'IP Salida',
        ];
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->rows as $r) {
            $data[] = [
                $r['fecha_fmt'],
                $r['dia_nombre'],
                $r['numero_empleado'] ?: '',
                $r['empleado'],
                $r['turno'] ? 'Turno '.$r['turno'] : '-',
                $r['horario_prog'] ?: 'Extra / Sin turno',
                $r['entrada'] ?: '-',
                $r['salida'] ?: '-',
                $r['estatus_label'],
                $r['estatus_entrada'] ?: '-',
                $r['estatus_salida'] ?: '-',
                (int) $r['minutos_retardo'],
                $r['horas_trabajadas_fmt'],
                $r['regularizado'] ? 'SÍ' : 'NO',
                $r['motivo'] ?: '',
                $r['entrada_ip'] ?: '',
                $r['salida_ip'] ?: '',
            ];
        }

        return $data;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '065F46'],
            ],
        ]);

        foreach ($this->rows as $idx => $r) {
            $excelRow = $idx + 2;
            $status = $r['estatus_general'] ?? '';

            if ($status === 'REGULARIZADA') {
                $sheet->getStyle("A{$excelRow}:Q{$excelRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FEF9C3');
            } elseif (in_array($status, ['FALTA', 'OMISION_SALIDA'], true)) {
                $sheet->getStyle("A{$excelRow}:Q{$excelRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FEE2E2');
            } elseif (in_array($status, ['VACACIONES', 'INCAPACIDAD', 'FESTIVO', 'PERMISO'], true)) {
                $sheet->getStyle("A{$excelRow}:Q{$excelRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('EFF6FF');
            }
        }

        return [];
    }
}