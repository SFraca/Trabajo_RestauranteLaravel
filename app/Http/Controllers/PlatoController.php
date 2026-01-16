<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PlatoController extends Controller
{
    public function index()
    {
        $platos = Plato::paginate(5);
        return view('platos', compact('platos'));
    }

    public function addToCart($id)
    {
        $plato = Plato::findOrFail($id);
        $cart = Session::get('cart', []);
        $cart[] = $plato;
        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Plato añadido al pedido');
    }
}
