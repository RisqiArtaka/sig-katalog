<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_profile_id',
        'category_id',
        'nama_produk',
        'slug',
        'harga',
        'deskripsi',
        'foto_produk',
        'status_moderasi',
        'catatan_moderasi',
    ];

    public function umkmProfile()
    {
        return $this->belongsTo(UmkmProfile::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}