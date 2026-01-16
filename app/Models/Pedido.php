<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = ['idCliente', 'precioTotal'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idCliente');
    }

    public function platos()
    {
        return $this->belongsToMany(Plato::class, 'plato_pedido', 'idPedido', 'idPlato');
    }
}
