<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->id();
            $table->string('base_currency', 3)->default('IDR'); // Base Currency (IDR)
            $table->string('target_currency', 3); // Target Currency (JPY, SGD)
            $table->decimal('rate', 10, 6); // Exchange Rate
            $table->timestamp('rate_date'); // Rate Date
            $table->string('source')->default('manual'); // Source (manual, api)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique(['base_currency', 'target_currency', 'rate_date']);
            $table->index(['target_currency', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_rates');
    }
};
