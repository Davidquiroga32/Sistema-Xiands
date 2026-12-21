<?php

namespace App\Exports;

use App\Models\Persona;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PersonasExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithTitle
{
    public function query()
    {
        return Persona::with(['creador', 'grupo'])->latest();
    }

    public function headings(): array
    {
        return [
            'Nombre Completo',
            'Cédula',
            'Correo Electrónico',
            'Teléfono',
            'Dirección',
            'Codeudor',
            'Grupo',
            'Registrado por',
            'Fecha Registro',
        ];
    }

    public function map($persona): array
    {
        return [
            $persona->nombre_completo,
            $persona->cedula,
            $persona->correo_electronico,
            $persona->numero_telefono,
            $persona->direccion,
            $persona->nombre_codeudor,
            $persona->grupo?->nombre ?? 'Sin grupo',
            $persona->creador?->name ?? '—',
            $persona->created_at?->format('Y-m-d H:i'),
        ];
    }

    public function title(): string
    {
        return 'Personas';
    }
}
