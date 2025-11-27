<?php

namespace App\Models;

use App\Models\Jenis;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jenis extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_jenis'
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'jenis_id');
    }
}
