@extends('layout')

@section('content')
<h2 class="mb-4">Historial de Pedidos</h2>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Cliente</th>
                        <th scope="col">Importe Total</th>
                        <th scope="col">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                    <tr>
                        <td class="text-muted">#{{ $pedido->id }}</td>
                        <td class="fw-bold">{{ $pedido->cliente->nombre }}</td>
                        <td class="text-success fw-bold">{{ number_format($pedido->precioTotal, 2) }} €</td>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
