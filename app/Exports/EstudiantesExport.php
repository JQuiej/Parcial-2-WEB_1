<?php

namespace App\Exports;

use App\Models\Estudiante;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Para los encabezados
use Maatwebsite\Excel\Concerns\WithMapping;  // Para dar formato a cada fila

class EstudiantesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $facultad_id;

    // 1. El controlador nos pasa el ID del filtro a través del constructor
    public function __construct($facultad_id = null)
    {
        $this->facultad_id = $facultad_id;
    }

    // 2. Este método obtiene la colección de datos de la BD
    public function collection()
    {
        $query = Estudiante::with('facultad');

        // Si recibimos un ID de facultad, lo usamos para filtrar
        if ($this->facultad_id) {
            $query->where('facultad_id', $this->facultad_id);
        }

        return $query->orderBy('nombre')->get();
    }

    // 3. Este método define los títulos de las columnas (la primera fila)
    public function headings(): array
    {
        return [
            'Carnet',
            'Nombre Completo',
            'Correo',
            'Facultad',
        ];
    }

    // 4. Este método transforma cada estudiante en un array para la fila del Excel
    public function map($estudiante): array
    {
        return [
            $estudiante->carnet,
            $estudiante->nombre,
            $estudiante->correo,
            $estudiante->facultad->nombre,
        ];
    }
}