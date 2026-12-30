<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }}</span>
        <input name="name" value="{{ old('name', $user->name ?? '') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:text-white/90">
        @error('name') <span class="mt-1 text-sm text-error-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Email') }}</span>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:text-white/90">
        @error('email') <span class="mt-1 text-sm text-error-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Role') }}</span>
        <select name="role" required class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            @foreach (['Admin', 'Staff'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? 'Staff') === $role)>{{ $role }}</option>
            @endforeach
        </select>
        @error('role') <span class="mt-1 text-sm text-error-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Password') }}</span>
        <input type="password" name="password" @required(!isset($user)) minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:text-white/90">
        @if (isset($user)) <span class="mt-1 block text-xs text-gray-500">{{ __('Leave blank to keep the current password.') }}</span> @endif
        @error('password') <span class="mt-1 text-sm text-error-600">{{ $message }}</span> @enderror
    </label>
</div>
<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ $submitLabel }}</button>
    <a href="{{ route('users.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">{{ __('Cancel') }}</a>
</div>
