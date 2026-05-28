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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('nickname')->nullable();   // e.g. "Family Van"
        $table->string('make');                   // Toyota
        $table->string('model');                  // Fortuner
        $table->year('year');
        $table->string('plate_number')->nullable();
        $table->string('color')->nullable();
        $table->integer('current_mileage')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
