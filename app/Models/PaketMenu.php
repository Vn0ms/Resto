<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_paket',
        'harga_normal',
        'harga_promo',
        'porsi',
        'isi_paket',
        'gambar',
        'is_active',
    ];

    protected $casts = [
        'isi_paket'   => 'array',
        'is_active'   => 'boolean',
        'harga_normal' => 'integer',
        'harga_promo'  => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
