<nav class="navbar navbar-expand-lg navbar-dark mb-5">
  <div class="container">
    <a class="navbar-brand" href="{{ route('inicio') }}">⚡ Sabor Digital</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-3 align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('platos.index') }}">Nuestra Carta</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('empresas.index') }}">Delivery Partners</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('pedidos.index') }}">Pedidos</a>
        </li>
        @auth
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown">
                    Hola, {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                        </form>
                    </li>
                </ul>
            </li>
        @else
            <li class="nav-item">
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-warning btn-sm" href="{{ route('register') }}">Registro</a>
            </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
