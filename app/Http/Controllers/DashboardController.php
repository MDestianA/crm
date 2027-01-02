<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Task;
use App\Support\MonthlyCounts;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $end = CarbonImmutable::now()->endOfMonth();
        $start = $end->subMonths(11)->startOfMonth();
        $months = [];

        for ($month = $start; $month <= $end; $month = $month->addMonth()) {
            $months[] = [
                'key' => strtolower($month->format('M')),
                'start' => $month->startOfMonth(),
                'end' => $month->endOfMonth(),
            ];
        }

        $toMonthlySeries = fn (array $counts) => array_map(
            fn (array $month) => $counts[$month['start']->format('Y-m')] ?? 0,
            $months,
        );
        $customersByMonth = $toMonthlySeries(MonthlyCounts::forPeriod('customers', 'created_at', $start, $end));
        $contactsByMonth = $toMonthlySeries(MonthlyCounts::forPeriod('contacts', 'created_at', $start, $end));
        $activitiesByMonth = $toMonthlySeries(MonthlyCounts::forPeriod('activities', 'activity_at', $start, $end));
        $completedTasksByMonth = $toMonthlySeries(MonthlyCounts::forPeriod(
            'tasks',
            'updated_at',
            $start,
            $end,
            fn ($query) => $query->where('status', 'Completed'),
        ));

        $taskTotal = Task::count();
        $completedTaskTotal = Task::where('status', 'Completed')->count();
        $statuses = collect(['Active', 'Inactive', 'Prospect'])
            ->mapWithKeys(fn (string $status) => [$status => Customer::where('status', $status)->count()]);

        return view('pages.dashboard.ecommerce', [
            'title' => 'CRM Dashboard',
            'dashboardData' => [
                'categories' => collect($months)->map(fn (array $month) => __('ecommerce.months.'.$month['key']))->all(),
                'customers' => $customersByMonth,
                'contacts' => $contactsByMonth,
                'activities' => $activitiesByMonth,
                'completedTasks' => $completedTasksByMonth,
                'taskTotal' => $taskTotal,
                'completedTaskTotal' => $completedTaskTotal,
                'customerTotal' => Customer::count(),
                'taskCompletionRate' => $taskTotal === 0 ? 0 : (int) round($completedTaskTotal / $taskTotal * 100),
                'customerStatuses' => $statuses->all(),
                'recentTasks' => Task::with('assignee')->latest()->orderByDesc('id')->limit(5)->get(),
            ],
        ]);
    }
}
