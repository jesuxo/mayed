<?php
// app/Models/SaprodPrecioCliente.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaprodPrecioCliente extends Model
{
    protected $table = 'saprod_precio_cliente';

    protected $fillable = [
        'codclie', 'codprod', 'comercial',
        'precio', 'observacion', 'usuario_id',
    ];

    protected $casts = [
        'precio' => 'float',
    ];
}
