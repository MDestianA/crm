@props(['task'])
@php
    $statusColor = $task->status === 'Completed' ? 'success' : ($task->status === 'Pending' ? 'warning' : 'primary');
@endphp
<tr>
    <td class="py-3 text-sm font-medium text-gray-800">
        <a href="{{ route('tasks.show', $task) }}" class="hover:text-brand-600">{{ $task->title }}</a>
    </td>
    <td class="py-3 text-sm text-gray-500">
        {{ $task->assignee?->name ?? '—' }}
    </td>
    <td class="py-3 text-sm text-gray-500">
        {{ $task->due_date?->locale('id')->translatedFormat('d F Y, H:i') ?? '—' }}
    </td>
    <td class="py-3 text-sm text-gray-500">
        <x-ui.badge size="sm" :color="$statusColor">
            {{ $task->status }}
        </x-ui.badge>
    </td>
</tr>
