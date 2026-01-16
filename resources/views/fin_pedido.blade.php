@extends('layout')

@section('content')
<div class="text-center mt-5">
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading">¡Pedido Realizado!</h4>
        <p>Su pedido ha sido procesado correctamente.</p>
    </div>
    <div class="mt-4">
        <a href="{{ route('inicio') }}" class="btn btn-primary">Inicio</a>
        <a href="{{ route('platos.index') }}" class="btn btn-secondary">Platos</a>
    </div>
</div>
@endsection
