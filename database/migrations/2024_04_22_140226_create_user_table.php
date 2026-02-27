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
        Schema::create('User', function (Blueprint $table) {
            $table->bigIncrements('User_ID');
            $table->string('User_Name', 100);
            $table->string('Username', 75)->unique();
            $table->string('Password', 75);
            $table->string('Email', 75)->unique();
            $table->string('Address', 75);
            $table->date('Birthdate');
            $table->string('Gender', 10);
            $table->boolean('Is_Admin')->default(false);
            $table->timestamps();
        });

        // Set AUTO_INCREMENT value to 40000
        DB::statement('ALTER TABLE User AUTO_INCREMENT = 40000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('User');
    }
};
