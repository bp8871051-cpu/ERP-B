<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\User;
use Illuminate\Console\Command;

class CheckProjectSla extends Command
{
    protected $signature = 'erp:check-project-sla';
    protected $description = 'Notify Project Managers & Admins for projects exceeding 15 days without completion';

    public function handle(): int
    {
        $cutoff = now()->subDays(15)->toDateString();

        $overdueProjects = Project::where('status', '!=', 'completed')
            ->whereNotNull('start_date')
            ->whereDate('start_date', '<=', $cutoff)
            ->whereNull('sla_notified_at')
            ->get();

        if ($overdueProjects->isEmpty()) {
            $this->info('No new overdue projects found.');
            return self::SUCCESS;
        }

        $recipients = User::whereIn('role', ['Project Manager', 'Super Admin', 'Admin'])->get();

        foreach ($overdueProjects as $project) {
            $days = now()->diffInDays($project->start_date);
            foreach ($recipients as $user) {
                try {
                    \App\Models\Notification::create([
                        'company_id' => $project->company_id,
                        'user_id' => $user->id,
                        'type' => 'project',
                        'title' => 'Project 15-Day SLA Exceeded',
                        'message' => "Project '{$project->name}' has been open for {$days} days and is not yet completed. Please update delay reason.",
                        'link' => '/app/projects',
                        'icon' => 'AlertTriangle',
                    ]);
                } catch (\Throwable $e) {}
            }

            $project->update(['sla_notified_at' => now()]);
        }

        $this->info("Notified for {$overdueProjects->count()} overdue project(s).");
        return self::SUCCESS;
    }
}
