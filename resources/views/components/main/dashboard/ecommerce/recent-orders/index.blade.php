@props(['tasks' => collect()])
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pt-4 pb-3 sm:px-6">
    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">
                {{ __('ecommerce.recentTasks.title') }}
            </h3>
        </div>

    </div>

    <div class="max-w-full overflow-x-auto">
        <table class="min-w-full">
            <!-- Table Header -->
            <thead class="border-y border-gray-100">
                <tr>
                    @foreach (['task', 'assignedTo', 'dueDate', 'status'] as $column)
                        <th class="py-3 text-start text-xs font-medium text-gray-500">
                            {{ __('ecommerce.recentTasks.' . $column) }}
                        </th>
                    @endforeach
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody class="divide-y divide-gray-100">
                @forelse ($tasks as $task)
                    <x-main.dashboard.ecommerce.recent-orders.order-row :task="$task" />
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-sm text-gray-500">{{ __('ecommerce.recentTasks.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
