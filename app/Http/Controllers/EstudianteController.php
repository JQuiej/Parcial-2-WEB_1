<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Facultad;
use Illuminate\Http\Request;
use App\Exports\EstudiantesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class EstudianteController extends Controller
{
    /**
     * Muestra una lista de los estudiantes, con opción de filtro por facultad.
     */
    public function index(Request $request)
    {
        $facultades = Facultad::all();
        $facultad_id_seleccionada = $request->get('facultad_id');

        $query = Estudiante::with('facultad');

        if ($facultad_id_seleccionada) {
            $query->where('facultad_id', $facultad_id_seleccionada);
        }

        $estudiantes = $query->orderBy('nombre')->get();

        return view('estudiantes.index', compact('estudiantes', 'facultades', 'facultad_id_seleccionada'));
    }

    /**
     * Muestra el formulario para crear un nuevo estudiante.
     */
    public function create()
    {
        $facultades = Facultad::orderBy('nombre')->get();
        return view('estudiantes.create', compact('facultades'));
    }

    /**
     * Almacena un nuevo estudiante en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'carnet' => 'required|string|unique:estudiantes,carnet|max:10',
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo',
            'facultad_id' => 'required|exists:facultades,id',
            'password' => 'required|string|min:8',
        ]);

        Estudiante::create([
            'carnet' => $request->carnet,
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'facultad_id' => $request->facultad_id,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante registrado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un estudiante existente.
     */
    public function edit(Estudiante $estudiante)
    {
        $facultades = Facultad::orderBy('nombre')->get();
        return view('estudiantes.edit', compact('estudiante', 'facultades'));
    }

    /**
     * Actualiza la información de un estudiante en la base de datos.
     */
    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'carnet' => 'required|string|max:10|unique:estudiantes,carnet,' . $estudiante->id,
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo,' . $estudiante->id,
            'facultad_id' => 'required|exists:facultades,id',
            'password' => 'nullable|string|min:8', // La contraseña es opcional al actualizar
        ]);

        $data = $request->only('carnet', 'nombre', 'correo', 'facultad_id');

        // Solo actualiza la contraseña si se proporcionó una nueva
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $estudiante->update($data);

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante actualizado exitosamente.');
    }

    /**
     * Elimina un estudiante de la base de datos.
     */
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante eliminado exitosamente.');
    }

    /**
     * Exporta la lista de estudiantes a un archivo PDF.
     */
    public function exportPdf(Request $request)
    {
        $facultad_id = $request->get('facultad_id');
        $query = Estudiante::with('facultad');

        if ($facultad_id) {
            $query->where('facultad_id', $facultad_id);
        }

        $estudiantes = $query->orderBy('nombre')->get();
        
        $pdf = Pdf::loadView('estudiantes.pdf', compact('estudiantes'));
        return $pdf->download('reporte_estudiantes.pdf');
    }

    /**
     * Exporta la lista de estudiantes a un archivo Excel.
     */
    public function exportExcel(Request $request)
    {
        $facultad_id = $request->get('facultad_id');
        return Excel::download(new EstudiantesExport($facultad_id), 'reporte_estudiantes.xlsx');
    }
}
