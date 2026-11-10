<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passcode_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_session_id')->nullable()->constrained('class_sessions')->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->char('entered_passcode', 4);
            $table->boolean('is_valid')->default(false)->index();
            $table->string('flag_reason')->nullable()->comment('e.g. expired, wrong_code, wrong_class');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('attempted_at');
            $table->timestamps();

            $table->index(['class_session_id', 'is_valid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passcode_attempts');
    }
};
