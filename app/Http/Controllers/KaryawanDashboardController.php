<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Note;
use App\Models\Task;
use App\Support\MonthlyCounts;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KaryawanDashboardController extends Controller
{
    public function __invoke(): View
    {
        // ID Staff yang sedang login
        $userId = Auth::id();

        // Periode 12 bulan terakhir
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
        $contactsByMonth = $toMonthlySeries(MonthlyCounts::forPeriod(
            'contacts',
            'contacts.created_at',
            $start,
            $end,
            fn ($query) => $query->join('customers', 'contacts.customer_id', '=', 'customers.id')
                ->where('customers.created_by', $userId),
        ));
        $activitiesByMonth = $toMonthlySeries(MonthlyCounts::forPeriod(
            'activities',
            'activity_at',
            $start,
            $end,
            fn ($query) => $query->where('user_id', $userId),
        ));
        $completedTasksByMonth = $toMonthlySeries(MonthlyCounts::forPeriod(
            'tasks',
            'updated_at',
            $start,
            $end,
            fn ($query) => $query->where('assigned_to', $userId)->where('status', 'Completed'),
        ));

        // Total Task Staff
        $taskTotal = Task::where('assigned_to', $userId)->count();

        // Total Task selesai
        $completedTaskTotal = Task::where('assigned_to', $userId)
            ->where('status', 'Completed')
            ->count();

        // Persentase penyelesaian Task
        $taskCompletionRate = $taskTotal === 0
            ? 0
            : (int) round(($completedTaskTotal / $taskTotal) * 100);

            // Status Customer

       $statuses = collect(['Active', 'Inactive', 'Prospect'])
    ->mapWithKeys(fn (string $status) => [
        $status => Customer::where('status', $status)->count()
    ]);

        // Total Activity Staff
        $activityTotal = Activity::where('user_id', $userId)->count();

        // Total Notes Staff
        $noteTotal = Note::where('user_id', $userId)->count();

        return view('staff.eccomerce', [
            'title' => 'CRM Dashboard',

            'dashboardData' => [

                // Grafik
                'categories' => collect($months)
                    ->map(fn (array $month) =>
                        __('ecommerce.months.' . $month['key'])
                    )->all(),

                'customers' => $customersByMonth,
                'contacts' => $contactsByMonth,
                'activities' => $activitiesByMonth,
                'completedTasks' => $completedTasksByMonth,

                // Statistik
               'customerTotal' => Customer::count(),
                'contactTotal' => Contact::whereHas('customer', fn ($query) =>
                    $query->where('created_by', $userId)
                )->count(),
                'activityTotal' => $activityTotal,
                'taskTotal' => $taskTotal,
                'completedTaskTotal' => $completedTaskTotal,
                'noteTotal' => $noteTotal,
                'taskCompletionRate' => $taskCompletionRate,

                // Status Customer
                'customerStatuses' => $statuses->all(),

                // Lima Task terbaru milik Staff
                'recentTasks' => Task::with('assignee')
                    ->where('assigned_to', $userId)
                    ->latest()
                    ->limit(5)
                    ->get(),
            ],
        ]);
    }
}
