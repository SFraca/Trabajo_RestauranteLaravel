<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        // Últimos 10 pedidos
        $pedidos = Pedido::with('cliente')->latest()->take(10)->get();
        return view('pedidos', compact('pedidos'));
    }
}
