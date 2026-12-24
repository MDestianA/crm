@props(['dashboardData'])
@php
    $stats = [
        ['key' => 'completedTasks', 'value' => $dashboardData['completedTaskTotal']],
        ['key' => 'totalTasks', 'value' => $dashboardData['taskTotal']],
    ];
@endphp
<div class="flex items-center justify-center gap-5 px-6 py-3 sm:gap-8 sm:py-5">
    @foreach ($stats as $index => $stat)
        @if ($index > 0)
            <div class="h-7 w-px bg-gray-200"></div>
        @endif
        <div>
            <p class="mb-1 text-center text-xs text-gray-500 sm:text-sm">
                {{ $stat['key'] === 'completedTasks' ? 'Tugas Selesai' : 'Total Tugas' }}
            </p>
            <p class="flex items-center justify-center gap-1 text-base font-semibold text-gray-800 sm:text-lg">
                {{ $stat['value'] }}
            </p>
        </div>
    @endforeach
</div>
