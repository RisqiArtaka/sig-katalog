<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'information_id',
        'umkm_profile_id',
        'status',
    ];

    public function information()
    {
        return $this->belongsTo(Information::class);
    }

    public function umkmProfile()
    {
        return $this->belongsTo(UmkmProfile::class);
    }
}