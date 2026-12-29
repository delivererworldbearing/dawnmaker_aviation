<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pilot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_lisensi', 20)->unique();
            $table->string('nama', 100);
            $table->string('pangkat', 30);
            $table->string('jenis_lisensi', 10);
            $table->integer('jam_terbang');
            $table->string('no_hp', 20);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pilot');
    }
};
