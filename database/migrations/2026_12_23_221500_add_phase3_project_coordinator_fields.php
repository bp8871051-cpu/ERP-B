<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crm_leads', function (Blueprint $table) {
            if (!Schema::hasColumn('crm_leads', 'application_number')) {
                $table->string('application_number', 100)->nullable()->after('site_survey_at');
            }
            if (!Schema::hasColumn('crm_leads', 'documents_verified_at')) {
                $table->timestamp('documents_verified_at')->nullable()->after('application_number');
            }
            if (!Schema::hasColumn('crm_leads', 'documents_verified_by')) {
                $table->unsignedBigInteger('documents_verified_by')->nullable()->after('documents_verified_at');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'lead_id')) {
                $table->unsignedBigInteger('lead_id')->nullable()->after('company_id');
            }
            if (!Schema::hasColumn('projects', 'final_quote_id')) {
                $table->unsignedBigInteger('final_quote_id')->nullable()->after('lead_id');
            }
            if (!Schema::hasColumn('projects', 'application_number')) {
                $table->string('application_number', 100)->nullable()->after('final_quote_id');
            }
            if (!Schema::hasColumn('projects', 'documents_verified_at')) {
                $table->timestamp('documents_verified_at')->nullable()->after('application_number');
            }
            if (!Schema::hasColumn('projects', 'documents_verified_by')) {
                $table->unsignedBigInteger('documents_verified_by')->nullable()->after('documents_verified_at');
            }
            if (!Schema::hasColumn('projects', 'project_opened_at')) {
                $table->timestamp('project_opened_at')->nullable()->after('documents_verified_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('crm_leads', function (Blueprint $table) {
            $table->dropColumn(['application_number', 'documents_verified_at', 'documents_verified_by']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'lead_id',
                'final_quote_id',
                'application_number',
                'documents_verified_at',
                'documents_verified_by',
                'project_opened_at',
            ]);
        });
    }
};
