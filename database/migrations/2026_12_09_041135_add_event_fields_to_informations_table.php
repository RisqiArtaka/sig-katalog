<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informations', function (Blueprint $table) {
            $table->enum('tipe', ['berita', 'event'])->default('berita')->after('user_id');
            $table->string('lokasi_event')->nullable()->after('konten');
            $table->date('tanggal_event')->nullable()->after('lokasi_event');
            $table->string('waktu_event', 100)->nullable()->after('tanggal_event');
        });
    }

    public function down(): void
    {
        Schema::table('informations', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'lokasi_event', 'tanggal_event', 'waktu_event']);
        });
    }
};