<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /** @use HasFactory<\Database\Factories\MenuFactory> */
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'image', 'sajian', 'tambah_ons', 'ons_ukuran', 'minuman_type'];

    protected $casts = [
        'sajian'       => 'array',
        'ons_ukuran'   => 'array',
        'minuman_type' => 'array',
        'price'        => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
