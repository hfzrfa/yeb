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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('reg_no')->unique(); // Registration Number
            $table->text('description'); // Description
            $table->decimal('amount_idr', 15, 2); // Amount in IDR
            $table->decimal('amount_jpy', 15, 2)->nullable(); // Amount in JPY
            $table->decimal('amount_sgd', 15, 2)->nullable(); // Amount in SGD
            $table->string('payment_method')->nullable(); // Payment method
            $table->string('location')->nullable(); // Location/Division
            $table->date('payment_date'); // Payment date
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['payment_date', 'status']);
            $table->index(['location', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
