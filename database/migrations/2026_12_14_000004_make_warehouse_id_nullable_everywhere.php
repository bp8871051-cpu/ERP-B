<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['purchases', 'purchase_orders', 'stocks', 'stock_movements'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'warehouse_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    try {
                        $table->dropForeign("{$tableName}_warehouse_id_foreign");
                    } catch (\Throwable $e) {
                        // Ignore if foreign key does not exist
                    }
                    $table->unsignedBigInteger('warehouse_id')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};
