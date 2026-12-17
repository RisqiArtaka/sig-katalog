<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Information extends Model
{
    use HasFactory;

    protected $table = 'informations';

    protected $fillable = [
        'user_id',
        'tipe',
        'judul',
        'slug',
        'konten',
        'lokasi_event',
        'tanggal_event',
        'waktu_event',
        'gambar',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function attendingUmkms()
    {
        return $this->belongsToMany(
            UmkmProfile::class,
            'event_participants',
            'information_id',
            'umkm_profile_id'
        )->wherePivot('status', 'mengikuti')->withTimestamps();
    }
}