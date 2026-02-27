<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('Transaction', function (Blueprint $table) {
            $table->bigIncrements('Transaction_ID');
            $table->unsignedBigInteger('User_ID');
            $table->unsignedBigInteger('Book_ID');
            $table->date('Borrow_Date');
            $table->date('Return_Date');
            $table->enum('Approved', ['true', 'false'])->nullable();
            $table->enum('Returned', ['true', 'false'])->nullable();
            $table->timestamps();
        
            // Define foreign key constraints
            $table->foreign('User_ID')->references('User_ID')->on('User');
            $table->foreign('Book_ID')->references('Book_ID')->on('Books');
        });

        // Set AUTO_INCREMENT value to 200000
        DB::statement('ALTER TABLE Transaction AUTO_INCREMENT = 200000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Transaction');
    }
};
