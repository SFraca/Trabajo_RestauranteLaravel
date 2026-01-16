@extends('layout')

@section('content')
<div class="row align-items-center min-vh-75 py-5">
    <div class="col-lg-6 mb-5 mb-lg-0 text-start">
        <span class="badge bg-danger rounded-pill mb-3 px-3 py-2">Nuevo Restaurante 2026</span>
        <h1 class="display-3 fw-bold mb-4 lh-1">Experiencia Gastronómica <span class="text-danger">Digital</span></h1>
        <p class="lead text-muted mb-5">Bienvenido a <strong>Sabor Digital</strong>. La fusión perfecta entre la alta cocina y la tecnología más avanzada. Pide online en segundos.</p>
        
        <div class="d-flex gap-3">
            <a href="{{ route('platos.index') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold">Ver Menú Completo</a>
            <a href="{{ route('empresas.index') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm">Delivery</a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="position-relative">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80" 
                 class="img-fluid rounded-4 shadow-lg position-relative z-2" 
                 alt="Plato Gourmet">
            <!-- Decorative circle -->
            <div class="position-absolute top-0 start-0 translate-middle bg-warning rounded-circle" style="width: 100px; height: 100px; opacity: 0.5; z-index: 1;"></div>
            <div class="position-absolute bottom-0 end-0 translate-middle-x bg-primary rounded-circle" style="width: 150px; height: 150px; opacity: 0.1; z-index: 1;"></div>
        </div>
    </div>
</div>
@endsection
