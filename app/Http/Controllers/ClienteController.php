<?php

namespace App\Http\Controllers;

use App\Http\Requests\DatosCliente;
use App\Models\Cliente;
use App\Models\EmpresaDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function create()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('platos.index')->with('error', 'El carrito está vacío');
        }

        $empresas = EmpresaDelivery::all();

        // If user is logged in, show a different view or autofill
        if (Auth::check()) {
            return view('formulario_cliente_auth', compact('empresas'));
        }

        return view('formulario_cliente', compact('empresas'));
    }

    public function store(Request $request)
    {
        // Custom request validation handling since we might not need all fields if Auth
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('platos.index')->with('error', 'El carrito está vacío');
        }

        $request->validate([
             'idEmpresa' => 'required|exists:empresa_deliveries,id',
        ]);

        $nombre = '';
        $telefono = '';
        $tarjeta = '';

        if (Auth::check()) {
            $user = Auth::user();
            $nombre = $user->name;
            $telefono = $user->telefono;
            $tarjeta = $user->tarjetaCredito;
        } else {
            // Validate manual inputs
            $request->validate([
                'nombre' => 'required|string|max:255',
                'telefono' => ['required', 'regex:/^[6789]\d{8}$/'],
                'tarjetaCredito' => 'required|digits_between:13,19',
            ]);
            $nombre = $request->nombre;
            $telefono = $request->telefono;
            $tarjeta = $request->tarjetaCredito;
        }

        // Create Cliente (Always new client per order as per instructions: "en base de datos se deberá guardar un nuevo cliente")
        // NOTE: Instructions say "guardar un nuevo cliente... Si después Juan realizara otro pedido, se añadiría otro cliente nuevo."
        // So we do NOT link to User model directly via FK, just copy data.
        
        $cliente = Cliente::create([
            'nombre' => $nombre,
            'telefono' => $telefono,
            'tarjetaCredito' => $tarjeta,
        ]);

        // Calculate Total
        $total = collect($cart)->sum('precio');

        // Create Pedido
        $pedido = $cliente->pedidos()->create([
            'precioTotal' => $total
        ]);

        // Attach Platos
        $platoIds = collect($cart)->pluck('id');
        $pedido->platos()->attach($platoIds);

        // Clear Session
        Session::forget('cart');

        return redirect()->route('fin_pedido');
    }
}
