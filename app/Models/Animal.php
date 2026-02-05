<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $fillable = [
    'nombre', 'tipo', 'peso', 'enfermedad', 'comentarios', 'id_dueno'
];

public function dueno()
{
    return $this->belongsTo(Dueno::class, 'id_dueno');
}

}
