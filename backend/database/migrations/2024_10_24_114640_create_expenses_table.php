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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_name'); // Name of the expense
            $table->decimal('amount', 10, 2); // Expense amount with 2 decimal places
            $table->string('category'); // Category (Food, Transport, etc.)
            $table->date('date'); // Date of the expense
            $table->timestamps(); // Created at and Updated at timestamps
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
