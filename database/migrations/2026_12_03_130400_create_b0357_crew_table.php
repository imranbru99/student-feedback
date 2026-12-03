<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0357_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->unsignedInteger('hours_week')->default(0);
            $table->string('station_name');
            $table->string('skill_name');
            $table->string('language_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0357_crew');
    }
};
