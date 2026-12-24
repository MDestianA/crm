<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Task;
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

        $customersByMonth = [];
        $contactsByMonth = [];
        $activitiesByMonth = [];
        $completedTasksByMonth = [];

        foreach ($months as $month) {
            $customersByMonth[] = Customer::whereBetween('created_at', [$month['start'], $month['end']])->count();
            $contactsByMonth[] = Contact::whereBetween('created_at', [$month['start'], $month['end']])->count();
            $activitiesByMonth[] = Activity::whereBetween('activity_at', [$month['start'], $month['end']])->count();
            $completedTasksByMonth[] = Task::where('status', 'Completed')
                ->whereBetween('updated_at', [$month['start'], $month['end']])
                ->count();
        }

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
