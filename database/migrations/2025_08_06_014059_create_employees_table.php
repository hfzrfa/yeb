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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique(); // Employee Code
            $table->string('full_name'); // Full Name
            $table->string('email')->unique()->nullable(); // Email
            $table->string('phone')->nullable(); // Phone
            $table->string('position'); // Position/Jabatan
            $table->string('department'); // Department/Division
            $table->string('location'); // Location (GA, HR, etc)
            $table->date('hire_date'); // Hire Date
            $table->enum('status', ['active', 'inactive', 'terminated'])->default('active');
            $table->decimal('base_salary', 12, 2)->nullable(); // Base Salary
            $table->text('address')->nullable(); // Address
            $table->string('bank_account')->nullable(); // Bank Account
            $table->string('bank_name')->nullable(); // Bank Name
            $table->timestamps();
            
            $table->index(['department', 'status']);
            $table->index(['location', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
