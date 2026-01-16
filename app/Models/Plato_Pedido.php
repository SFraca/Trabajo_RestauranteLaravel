<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plato_Pedido extends Model
{
    use HasFactory;

    protected $table = 'plato_pedido';
    protected $fillable = ['idPlato', 'idPedido'];
}
