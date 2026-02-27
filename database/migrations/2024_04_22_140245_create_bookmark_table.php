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
        Schema::create('Bookmark', function (Blueprint $table) {
            $table->bigIncrements('Bookmark_ID');
            $table->unsignedBigInteger('User_ID');
            $table->unsignedBigInteger('Book_ID');
            $table->timestamps();

            // Define foreign key constraints
            $table->foreign('User_ID')->references('User_ID')->on('User');
            $table->foreign('Book_ID')->references('Book_ID')->on('Books');
        });

        // Set AUTO_INCREMENT value to 800000
        DB::statement('ALTER TABLE Bookmark AUTO_INCREMENT = 800000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Bookmark');
    }
};
