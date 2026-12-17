<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('information_id')->constrained('informations')->onDelete('cascade');
            $table->foreignId('umkm_profile_id')->constrained('umkm_profiles')->onDelete('cascade');
            $table->enum('status', ['mengikuti', 'tidak_mengikuti']);
            $table->timestamps();

            $table->unique(['information_id', 'umkm_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_participants');
    }
};