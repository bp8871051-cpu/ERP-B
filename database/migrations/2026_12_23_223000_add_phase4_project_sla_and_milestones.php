<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'progress_percentage')) {
                $table->unsignedTinyInteger('progress_percentage')->default(0)->after('status');
            }
            if (!Schema::hasColumn('projects', 'milestones')) {
                $table->json('milestones')->nullable()->after('progress_percentage');
            }
            if (!Schema::hasColumn('projects', 'work_notes')) {
                $table->text('work_notes')->nullable()->after('milestones');
            }
            if (!Schema::hasColumn('projects', 'delay_reason')) {
                $table->text('delay_reason')->nullable()->after('work_notes');
            }
            if (!Schema::hasColumn('projects', 'sla_notified_at')) {
                $table->timestamp('sla_notified_at')->nullable()->after('delay_reason');
            }
            if (!Schema::hasColumn('projects', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('sla_notified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'progress_percentage',
                'milestones',
                'work_notes',
                'delay_reason',
                'sla_notified_at',
                'completed_at',
            ]);
        });
    }
};
