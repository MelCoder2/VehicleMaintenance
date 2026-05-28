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
    Schema::create('maintenance_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
        $table->foreignId('service_type_id')->constrained()->cascadeOnDelete();
        $table->date('service_date');
        $table->integer('mileage_at_service');
        $table->decimal('cost', 10, 2)->nullable();
        $table->string('shop_name')->nullable();
        $table->text('notes')->nullable();
        $table->date('next_service_date')->nullable();
        $table->integer('next_service_mileage')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
