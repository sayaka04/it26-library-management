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
        Schema::create('Books', function (Blueprint $table) {
            $table->bigIncrements('Book_ID');
            $table->string('Book_Title', 100);
            $table->string('Author', 100);
            $table->string('ISBN', 13)->unique()->nullable();
            $table->date('Published_Date');
            $table->string('DDC_Class', 100);
            $table->integer('Class_Number');
            $table->enum('Available', ['Yes', 'No'])->default('Yes');
            $table->integer('Copies');
            $table->integer('Value');
            $table->boolean('Is_Archived')->default(false);
            $table->timestamps();
        });

        // Set AUTO_INCREMENT value to 600000
        DB::statement('ALTER TABLE Books AUTO_INCREMENT = 600000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Books');
    }
};
