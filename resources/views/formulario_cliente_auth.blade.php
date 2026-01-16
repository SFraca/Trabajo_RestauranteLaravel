@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark py-3">
                <h3 class="mb-0 text-center">Confirmar Pedido (Usuario: {{ Auth::user()->name }})</h3>
            </div>
            <div class="card-body p-4">
                <p class="lead text-center">Utilizaremos tus datos guardados:</p>
                <div class="alert alert-light border">
                    <ul class="list-unstyled mb-0">
                        <li><strong>Teléfono:</strong> {{ Auth::user()->telefono }}</li>
                        <li><strong>Tarjeta:</strong> **** **** **** {{ substr(Auth::user()->tarjetaCredito, -4) }}</li>
                    </ul>
                </div>

                <form action="{{ route('cliente.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="idEmpresa" class="form-label fw-bold">Seleccione Empresa de Reparto</label>
                        <select class="form-select form-select-lg @error('idEmpresa') is-invalid @enderror" id="idEmpresa" name="idEmpresa" required>
                            <option value="">Seleccione una opción...</option>
                            @foreach($empresas as $empresa)
                                <option value="{{ $empresa->id }}" {{ old('idEmpresa') == $empresa->id ? 'selected' : '' }}>
                                    {{ $empresa->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('idEmpresa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg py-3 fw-bold">Confirmar Pedido Rápido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
