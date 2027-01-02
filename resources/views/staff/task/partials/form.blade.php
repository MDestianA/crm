@php($editing = isset($task))
@php($inputClass = 'w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90')

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Task Title') }} <span class="text-error-500">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $task->title ?? '') }}" required maxlength="255" class="{{ $inputClass }}">
        @error('title')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="customer_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Customer') }}</label>
        <select id="customer_id" name="customer_id" class="{{ $inputClass }}"><option value="">{{ __('No customer') }}</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected((string) old('customer_id', $task->customer_id ?? '') === (string) $customer->id)>{{ $customer->name }}</option>@endforeach</select>
        @error('customer_id')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="assigned_to" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Assignee') }} <span class="text-error-500">*</span></label>
        <select id="assigned_to" name="assigned_to" required class="{{ $inputClass }}">@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) old('assigned_to', $task->assigned_to ?? auth()->id()) === (string) $user->id)>{{ $user->name }}</option>@endforeach</select>
        @error('assigned_to')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="due_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Due Date') }}</label>
        <input id="due_date" name="due_date" type="datetime-local" value="{{ old('due_date', isset($task->due_date) ? $task->due_date->format('Y-m-d\TH:i') : '') }}" class="{{ $inputClass }}">
        @error('due_date')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="priority" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Priority') }} <span class="text-error-500">*</span></label>
        <select id="priority" name="priority" required class="{{ $inputClass }}">@foreach (['Low', 'Medium', 'High'] as $priority)<option value="{{ $priority }}" @selected(old('priority', $task->priority ?? 'Medium') === $priority)>{{ __($priority) }}</option>@endforeach</select>
        @error('priority')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Status') }} <span class="text-error-500">*</span></label>
        <select id="status" name="status" required class="{{ $inputClass }}">@foreach (['Pending', 'In Progress', 'Completed'] as $status)<option value="{{ $status }}" @selected(old('status', $task->status ?? 'Pending') === $status)>{{ __($status) }}</option>@endforeach</select>
        @error('status')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $task->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
    </div>
</div>
<div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
    <a href="{{ route('karyawan.tasks.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">{{ __('Cancel') }}</a>
    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ $editing ? __('Save Task') : __('Create Task') }}</button>
</div>
