<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangKami extends Model
{
    protected $table = 'tentangkami';

    protected $fillable = ['logo', 'deskripsi'];
}
