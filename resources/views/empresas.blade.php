@extends('layout')

@section('content')
<h2 class="mb-4">Empresas de Reparto</h2>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-bordered table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th class="p-3">Empresa</th>
                    <th class="p-3">Contacto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empresas as $empresa)
                <tr>
                    <td class="p-3 fw-semibold">{{ $empresa->nombre }}</td>
                    <td class="p-3 text-muted">{{ $empresa->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $empresas->links() }}
</div>
@endsection
