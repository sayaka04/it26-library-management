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
        Schema::create('archive', function (Blueprint $table) {
            $table->bigIncrements('Archive_ID');
            $table->unsignedBigInteger('Book_ID');
            $table->timestamps();

            $table->foreign('Book_ID')->references('Book_ID')->on('Books');
        });

        // Set AUTO_INCREMENT value to 800000
        DB::statement('ALTER TABLE Bookmark AUTO_INCREMENT = 1500000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archive');
    }
};
