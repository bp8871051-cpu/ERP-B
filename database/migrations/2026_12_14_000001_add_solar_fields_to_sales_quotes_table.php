<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_quotes', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_quotes', 'subject')) {
                $table->string('subject')->nullable()->after('quote_number');
            }
            if (!Schema::hasColumn('sales_quotes', 'round_off')) {
                $table->decimal('round_off', 15, 2)->default(0)->after('discount_total');
            }
            if (!Schema::hasColumn('sales_quotes', 'terms_and_conditions')) {
                $table->text('terms_and_conditions')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('sales_quotes', 'benefits')) {
                $table->text('benefits')->nullable()->after('terms_and_conditions');
            }
            if (!Schema::hasColumn('sales_quotes', 'payment_terms')) {
                $table->text('payment_terms')->nullable()->after('benefits');
            }
            if (!Schema::hasColumn('sales_quotes', 'bos_items')) {
                $table->json('bos_items')->nullable()->after('payment_terms');
            }
        });

        Schema::table('sales_quote_items', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_quote_items', 'hsn_code')) {
                $table->string('hsn_code', 50)->nullable()->after('description');
            }
            if (!Schema::hasColumn('sales_quote_items', 'unit')) {
                $table->string('unit', 30)->nullable()->after('hsn_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_quotes', function (Blueprint $table) {
            $table->dropColumn(['subject', 'round_off', 'terms_and_conditions', 'benefits', 'payment_terms', 'bos_items']);
        });
        Schema::table('sales_quote_items', function (Blueprint $table) {
            $table->dropColumn(['hsn_code', 'unit']);
        });
    }
};
