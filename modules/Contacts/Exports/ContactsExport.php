<?php

namespace Modules\Contacts\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Modules\Contacts\Models\Field;

class ContactsExport implements FromArray, WithHeadings
{
    protected $contacts;

    public function headings(): array
    {
        $headings = [
            'Expediente',
            'Nombre',
            'Telefono',
            'Email',
            'Observaciones',
            'Grupo',
        ];

        $cs = Field::get();
        foreach ($cs as $value) {
            $headings[] = $value->name;
        }

        return array_map(function ($heading) {
            return is_string($heading) ? mb_strtoupper($heading, 'UTF-8') : $heading;
        }, $headings);
    }

    public function __construct(array $contacts)
    {
        $this->contacts = $contacts;
    }

    public function array(): array
    {
        return array_map(function ($row) {
            if (!is_array($row)) {
                return is_string($row) ? mb_strtoupper($row, 'UTF-8') : $row;
            }

            return array_map(function ($cell) {
                return is_string($cell) ? mb_strtoupper($cell, 'UTF-8') : $cell;
            }, $row);
        }, $this->contacts);
    }
}