<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'proveedor_id',
        'user_id',
        'total',
        'metodo_pago',
        'fecha_compra',
        'nro_comprobante'
    ];
    
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class);
    }

   

}
