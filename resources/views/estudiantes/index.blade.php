@extends('layouts.app')

@section('title', 'Listado de Estudiantes')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Listado de Estudiantes</h3>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">Registrar Nuevo Estudiante</a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filtro y Exportación -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form action="{{ route('estudiantes.index') }}" method="GET" class="d-flex">
                    <select name="facultad_id" class="form-select me-2">
                        <option value="">-- Todas las facultades --</option>
                        @foreach($facultades as $facultad)
                            <option value="{{ $facultad->id }}" {{ $facultad_id_seleccionada == $facultad->id ? 'selected' : '' }}>
                                {{ $facultad->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-info me-2">Filtrar</button>
                    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Limpiar</a>
                </form>
            </div>
            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                <a href="{{ route('estudiantes.export.pdf', ['facultad_id' => $facultad_id_seleccionada]) }}" class="btn btn-danger">Exportar a PDF</a>
                <a href="{{ route('estudiantes.export.excel', ['facultad_id' => $facultad_id_seleccionada]) }}" class="btn btn-success">Exportar a Excel</a>
            </div>
        </div>


        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Carnet</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Facultad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($estudiantes as $estudiante)
                        <tr>
                            <td>
                                {{ substr($estudiante->carnet, 0, 4) }} - {{ substr($estudiante->carnet, 4, 2) }} - {{ substr($estudiante->carnet, 6) }}
                            </td>
                            <td>{{ $estudiante->nombre }}</td>
                            <td>{{ $estudiante->correo }}</td>
                            <td>{{ $estudiante->facultad->nombre }}</td>
                            <td>
                                <a href="{{ route('estudiantes.edit', $estudiante) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('estudiantes.destroy', $estudiante) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este estudiante?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay estudiantes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
