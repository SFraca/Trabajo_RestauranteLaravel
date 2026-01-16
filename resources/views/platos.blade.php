@extends('layout')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h2>Nuestra Carta</h2>
    </div>
    <div class="col-auto">
        <a href="{{ route('cliente.create') }}" class="btn btn-success btn-lg">
            <span class="me-2">🛒</span>Finalizar Pedido
        </a>
    </div>
</div>

<div class="card bg-white">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="p-3">Plato</th>
                    <th class="p-3">Precio</th>
                    <th class="p-3 text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($platos as $plato)
                <tr>
                    <td class="p-3 fw-bold">{{ $plato->nombre }}</td>
                    <td class="p-3">{{ number_format($plato->precio, 2) }} €</td>
                    <td class="p-3 text-end">
                        <form action="{{ route('platos.add', $plato->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                Añadir al Pedido
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4 pt-2">
    {{ $platos->links() }}
</div>
@endsection
