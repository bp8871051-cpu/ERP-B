<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HrIncentiveController extends Controller
{
    /**
     * Phase 6: Monthly incentive report.
     * Rule: Only employees with >= 7 completed/final projects in the month qualify for incentive.
     * 6 or fewer projects in a month = not eligible (0 incentive).
     */
    public function index(Request $request): JsonResponse
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $perProjectRate = (float) $request->input('rate_per_project', 1000);

        $users = User::select('id', 'name', 'role', 'email')->get();

        $results = $users->map(function ($user) use ($month, $year, $perProjectRate) {
            $completedCount = Project::where('created_by', $user->id)
                ->where('status', 'completed')
                ->whereMonth('completed_at', $month)
                ->whereYear('completed_at', $year)
                ->count();

            $eligible = $completedCount >= 7;

            return [
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'completed_projects' => $completedCount,
                'min_required' => 7,
                'eligible' => $eligible,
                'incentive_amount' => $eligible ? ($completedCount * $perProjectRate) : 0,
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'month' => $month,
            'year' => $year,
            'data' => $results,
        ]);
    }
}
