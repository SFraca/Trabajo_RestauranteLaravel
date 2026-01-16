@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h3 class="mb-0 text-center">Finalizar Pedido</h3>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('cliente.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-bold">Nombre Completo</label>
                        <input type="text" class="form-control form-control-lg @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre') }}">
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label fw-bold">Teléfono de Contacto</label>
                        <input type="text" class="form-control form-control-lg @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 612345678">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tarjetaCredito" class="form-label fw-bold">Tarjeta de Crédito</label>
                        <input type="text" class="form-control form-control-lg @error('tarjetaCredito') is-invalid @enderror" id="tarjetaCredito" name="tarjetaCredito" value="{{ old('tarjetaCredito') }}" placeholder="XXXX XXXX XXXX XXXX">
                        @error('tarjetaCredito')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="idEmpresa" class="form-label fw-bold">Empresa de Reparto</label>
                        <select class="form-select form-select-lg @error('idEmpresa') is-invalid @enderror" id="idEmpresa" name="idEmpresa">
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
                        <button type="submit" class="btn btn-primary btn-lg py-3">Confirmar y Pagar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
