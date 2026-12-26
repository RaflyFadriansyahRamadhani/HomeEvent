<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama', 'gambar'];

    public function artikel()
    {
        return $this->hasMany(Artikel::class);
    }

    public function acara()
    {
        return $this->hasMany(Acara::class, 'genre', 'nama');
    }
}
