<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'quality_status')) {
                $table->string('quality_status', 30)->default('pending')->after('completed_at');
            }
            if (!Schema::hasColumn('projects', 'quality_notes')) {
                $table->text('quality_notes')->nullable()->after('quality_status');
            }
            if (!Schema::hasColumn('projects', 'quality_checked_at')) {
                $table->timestamp('quality_checked_at')->nullable()->after('quality_notes');
            }
            if (!Schema::hasColumn('projects', 'service_status')) {
                $table->string('service_status', 30)->default('pending')->after('quality_checked_at');
            }
            if (!Schema::hasColumn('projects', 'service_notes')) {
                $table->text('service_notes')->nullable()->after('service_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'quality_status',
                'quality_notes',
                'quality_checked_at',
                'service_status',
                'service_notes',
            ]);
        });
    }
};
