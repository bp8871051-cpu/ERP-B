<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_quotes', function (Blueprint $table) {
            if (!Schema::hasColumn('sales_quotes', 'parent_quote_id')) {
                $table->unsignedBigInteger('parent_quote_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('sales_quotes', 'revision_number')) {
                $table->unsignedInteger('revision_number')->default(0)->after('quote_number');
            }
            if (!Schema::hasColumn('sales_quotes', 'is_final')) {
                $table->boolean('is_final')->default(false)->after('status');
            }
        });

        Schema::table('crm_leads', function (Blueprint $table) {
            if (!Schema::hasColumn('crm_leads', 'payment_mode')) {
                $table->string('payment_mode', 20)->nullable()->after('status');
            }
            if (!Schema::hasColumn('crm_leads', 'site_survey_notes')) {
                $table->text('site_survey_notes')->nullable()->after('payment_mode');
            }
            if (!Schema::hasColumn('crm_leads', 'site_survey_at')) {
                $table->timestamp('site_survey_at')->nullable()->after('site_survey_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales_quotes', function (Blueprint $table) {
            $table->dropColumn(['parent_quote_id', 'revision_number', 'is_final']);
        });

        Schema::table('crm_leads', function (Blueprint $table) {
            $table->dropColumn(['payment_mode', 'site_survey_notes', 'site_survey_at']);
        });
    }
};
