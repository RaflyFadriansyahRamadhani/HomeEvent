<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acara extends Model
{
    protected $table = 'acara';

    protected $fillable = ['nama', 'gambar', 'tanggal', 'genre', 'link', 'tempat', 'deskripsi', 'status'];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'genre', 'nama');
    }
}
