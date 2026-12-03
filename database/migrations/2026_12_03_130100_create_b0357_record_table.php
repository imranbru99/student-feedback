<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0357_record', function (Blueprint $table) {
            $table->id();
            $table->string('student_code');
            $table->string('course_name');
            $table->date('enrolled_on')->nullable();
            $table->date('session_on')->nullable();
            $table->date('due_on')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0357_record');
    }
};
