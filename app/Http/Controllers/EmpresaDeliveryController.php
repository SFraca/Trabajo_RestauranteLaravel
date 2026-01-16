<?php

namespace App\Http\Controllers;

use App\Models\EmpresaDelivery;
use Illuminate\Http\Request;

class EmpresaDeliveryController extends Controller
{
    public function index()
    {
        $empresas = EmpresaDelivery::paginate(5);
        return view('empresas', compact('empresas'));
    }
}
