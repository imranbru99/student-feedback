<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0357_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->string('tax_number');
            $table->string('currency_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0357_supply');
    }
};
