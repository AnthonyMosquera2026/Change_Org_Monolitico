<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = ['peticione_id', 'nombre', 'ruta'];

    public function peticione()
    {
        return $this->belongsTo(Peticione::class);
    }
}
