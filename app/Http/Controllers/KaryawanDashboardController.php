<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Note;
use App\Models\Task;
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

        // Data grafik
        $customersByMonth = [];
        $contactsByMonth = [];
        $activitiesByMonth = [];
        $completedTasksByMonth = [];

        foreach ($months as $month) {

            $customersByMonth[] = Customer::whereBetween(
    'created_at',
    [$month['start'], $month['end']]
)->count();

            $contactsByMonth[] = Contact::whereHas('customer', fn ($query) =>
                $query->where('created_by', $userId)
            )->whereBetween('created_at', [$month['start'], $month['end']])->count();

            // Activity milik Staff yang login
            $activitiesByMonth[] = Activity::where('user_id', $userId)
                ->whereBetween(
                    'activity_at',
                    [$month['start'], $month['end']]
                )
                ->count();

            // Task yang ditugaskan kepada Staff yang login
            $completedTasksByMonth[] = Task::where('assigned_to', $userId)
                ->where('status', 'Completed')
                ->whereBetween(
                    'updated_at',
                    [$month['start'], $month['end']]
                )
                ->count();
        }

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
