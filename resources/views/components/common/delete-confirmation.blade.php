@props([
    'action',
    'message',
    'buttonClass' => 'font-medium text-error-600 hover:text-error-700 dark:text-error-400',
])

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="inline-flex">
    <button type="button" class="{{ $buttonClass }}" @click="open = true">
        {{ __('Delete') }}
    </button>

    <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-999999 flex items-center justify-center p-4" role="dialog" aria-modal="true" @click.self="open = false">
        <div class="absolute inset-0 bg-gray-900/50" @click="open = false"></div>

        <div x-show="open" x-transition class="relative w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
            <div class="flex size-12 items-center justify-center rounded-full bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-800 dark:text-white/90">{{ __('Confirm deletion') }}</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $message }}</p>

            <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5" @click="open = false">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-error-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs hover:bg-error-600 focus:outline-hidden focus:ring-3 focus:ring-error-500/20">
                    {{ __('Delete') }}
                </button>
            </form>
        </div>
    </div>
</div>
