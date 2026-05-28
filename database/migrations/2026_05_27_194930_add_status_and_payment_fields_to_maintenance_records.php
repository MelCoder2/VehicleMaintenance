<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_records', 'status')) {
                $table->enum('status', ['pending', 'in_progress', 'completed'])
                      ->default('pending')
                      ->after('notes');
            }

            if (!Schema::hasColumn('maintenance_records', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('status');
            }

            if (!Schema::hasColumn('maintenance_records', 'payment_status')) {
                $table->enum('payment_status', ['unpaid', 'paid', 'waived'])
                      ->default('unpaid')
                      ->after('completed_at');
            }

            if (!Schema::hasColumn('maintenance_records', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            }

            if (!Schema::hasColumn('maintenance_records', 'payment_method')) {
                $table->string('payment_method', 50)->nullable()->after('paid_at');
            }

            if (!Schema::hasColumn('maintenance_records', 'payment_reference')) {
                $table->string('payment_reference', 100)->nullable()->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_records', function (Blueprint $table) {
            $columns = [
                'status', 'completed_at', 'payment_status',
                'paid_at', 'payment_method', 'payment_reference',
            ];

            $existing = array_filter(
                $columns,
                fn($col) => Schema::hasColumn('maintenance_records', $col)
            );

            if (!empty($existing)) {
                $table->dropColumn(array_values($existing));
            }
        });
    }
};