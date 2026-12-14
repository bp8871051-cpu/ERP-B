<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['purchase_orders', 'purchases', 'purchase_returns'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'supplier_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('supplier_id')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};
