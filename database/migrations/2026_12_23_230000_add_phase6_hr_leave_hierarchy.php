<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hr_leaves')) {
            Schema::table('hr_leaves', function (Blueprint $table) {
                if (!Schema::hasColumn('hr_leaves', 'approval_stage')) {
                    $table->string('approval_stage', 40)->default('head_pending')->after('status');
                }
                if (!Schema::hasColumn('hr_leaves', 'head_approved_by')) {
                    $table->unsignedBigInteger('head_approved_by')->nullable()->after('approval_stage');
                }
                if (!Schema::hasColumn('hr_leaves', 'hr_approved_by')) {
                    $table->unsignedBigInteger('hr_approved_by')->nullable()->after('head_approved_by');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hr_leaves')) {
            Schema::table('hr_leaves', function (Blueprint $table) {
                $table->dropColumn(['approval_stage', 'head_approved_by', 'hr_approved_by']);
            });
        }
    }
};
