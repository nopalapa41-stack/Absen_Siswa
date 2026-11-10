<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->char('passcode', 4)->comment('4-digit classroom passcode shown on whiteboard');
            $table->enum('status', ['active', 'paused', 'closed', 'expired'])->default('active')->index();
            $table->unsignedSmallInteger('passcode_duration_seconds')->default(30);
            $table->timestamp('opened_at');
            $table->timestamp('passcode_expires_at');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            // A class can only have one active session at a time
            $table->index(['school_class_id', 'status']);
            $table->index(['passcode', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_sessions');
    }
};
