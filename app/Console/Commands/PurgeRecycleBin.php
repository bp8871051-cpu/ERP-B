<?php

namespace App\Console\Commands;

use App\Models\CrmLead;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Product;
use App\Models\Project;
use App\Models\SalesQuote;
use App\Models\Task;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class PurgeRecycleBin extends Command
{
    protected $signature = 'erp:purge-recycle-bin';
    protected $description = 'Permanently purge soft-deleted records older than 30 days';

    public function handle(): int
    {
        $cutoff = now()->subDays(30);
        $models = [
            CrmLead::class,
            Customer::class,
            SalesQuote::class,
            Document::class,
            Product::class,
            Vendor::class,
            Project::class,
            Task::class,
        ];

        $totalPurged = 0;
        foreach ($models as $modelClass) {
            $table = (new $modelClass())->getTable();
            if (!Schema::hasColumn($table, 'deleted_at')) {
                continue;
            }
            $count = $modelClass::onlyTrashed()->where('deleted_at', '<=', $cutoff)->forceDelete();
            $totalPurged += $count;
        }

        $this->info("Purged {$totalPurged} expired recycle bin records older than 30 days.");
        return self::SUCCESS;
    }
}
