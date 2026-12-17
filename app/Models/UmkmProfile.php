<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmkmProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_toko',
        'deskripsi',
        'alamat',
        'latitude',
        'longitude',
        'no_whatsapp',
        'link_shopee',
        'foto_toko',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function eventParticipations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function events()
    {
        return $this->belongsToMany(
            Information::class,
            'event_participants',
            'umkm_profile_id',
            'information_id'
        )->withPivot('status')->withTimestamps();
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (!$this->no_whatsapp) {
            return null;
        }
        $clean = preg_replace('/[^0-9]/', '', $this->no_whatsapp);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        }
        return 'https://wa.me/' . $clean;
    }

    public function getGoogleMapsRouteAttribute(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
    }
}