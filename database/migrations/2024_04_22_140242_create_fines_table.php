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
        Schema::create('Fines', function (Blueprint $table) {
            $table->bigIncrements('Fine_ID');
            $table->unsignedBigInteger('Transaction_ID');
            $table->string('Reason', 20);
            $table->decimal('Amount', 10, 2);
            $table->enum('Paid', ['true', 'false'])->default('false');
            $table->timestamps();

            // Define foreign key constraint
            $table->foreign('Transaction_ID')->references('Transaction_ID')->on('Transaction');
        });

        // Set AUTO_INCREMENT value to 400000
        DB::statement('ALTER TABLE Fines AUTO_INCREMENT = 400000;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Fines');
    }
};
