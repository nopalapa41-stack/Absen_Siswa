<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('Sekolah Menengah Atas 1');
            $table->time('school_start_time')->default('07:00:00');
            $table->unsignedSmallInteger('late_cutoff_minutes')->default(15);
            $table->unsignedSmallInteger('passcode_expiration_seconds')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
