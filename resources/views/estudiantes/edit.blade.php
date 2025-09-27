@extends('layouts.app')

@section('title', 'Editar Estudiante')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3>Editar Información del Estudiante</h3>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                         <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('estudiantes.update', $estudiante) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="carnet_visual" class="form-label">Carnet (Ej: 1190-22-6422)</label>
                        <input type="text" class="form-control" id="carnet_visual" placeholder="Ingrese el carnet" maxlength="12">
                        <input type="hidden" name="carnet" id="carnet_hidden" value="{{ old('carnet', $estudiante->carnet) }}">
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $estudiante->nombre) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" value="{{ old('correo', $estudiante->correo) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="facultad_id" class="form-label">Facultad</label>
                        <select class="form-select" id="facultad_id" name="facultad_id" required>
                            @foreach($facultades as $facultad)
                                <option value="{{ $facultad->id }}" {{ old('facultad_id', $estudiante->facultad_id) == $facultad->id ? 'selected' : '' }}>
                                    {{ $facultad->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <div class="form-text">Deje este campo en blanco si no desea cambiar la contraseña.</div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const carnetVisual = document.getElementById('carnet_visual');
    const carnetHidden = document.getElementById('carnet_hidden');

    function formatCarnet(value) {
        let digits = value.replace(/\D/g, '');
        carnetHidden.value = digits;
        
        let formattedValue = '';
        if (digits.length > 0) { formattedValue = digits.substring(0, 4); }
        if (digits.length > 4) { formattedValue += '-' + digits.substring(4, 6); }
        if (digits.length > 6) { formattedValue += '-' + digits.substring(6, 10); }
        carnetVisual.value = formattedValue;
    }

    formatCarnet(carnetHidden.value);

    carnetVisual.addEventListener('input', function(e) {
        formatCarnet(e.target.value);
    });
});
</script>
@endpush