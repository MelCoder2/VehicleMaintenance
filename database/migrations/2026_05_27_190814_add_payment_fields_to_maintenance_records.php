<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->enum('payment_status', ['unpaid', 'paid', 'waived'])
                  ->default('unpaid')
                  ->after('cost');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
            $table->string('payment_method', 50)->nullable()->after('paid_at'); // cash, card, gcash, etc.
            $table->string('payment_reference', 100)->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'paid_at', 'payment_method', 'payment_reference']);
        });
    }
};