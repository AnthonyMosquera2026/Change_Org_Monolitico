<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peticione extends Model
{
    //
    use HasFactory;

    protected $fillable = ['titulo', 'descripcion', 'destinatario', 'firmantes', 'estado'];

    public function categoria()
    {
        return $this->belongsTo('App\Models\Categoria');
    }

    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    public function firmas(){
        return $this->belongsToMany('App\Models\User');
    }
    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function getImagenUrlAttribute()
    {
        $file = $this->files->first();

        return $file
            ? asset('storage/' . $file->ruta)
            : 'https://picsum.photos/seed/peticion' . $this->id . '/1200/675';
    }
}
