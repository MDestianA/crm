@props(['tabs'])

<div class="mb-6 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h3 class="text-lg font-semibold text-gray-800">
            {{ __('ecommerce.crm.activityStatistics') }}
        </h3>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('ecommerce.crm.activityStatisticsSubtitle') }}
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 sm:justify-end">
        <x-ui.button-group class="gap-0.5 rounded-lg bg-gray-100 p-0.5 *:data-slot:rounded-md!">
            @foreach ($tabs as $tab)
                <x-ui.button variant="none" size="sm" class="h-8 px-3 text-sm font-medium transition-colors"
                    x-bind:class="tab === '{{ $tab }}'
                        ? 'bg-white text-gray-900 shadow-theme-xs hover:bg-white hover:text-gray-900'
                        : 'text-gray-500 hover:bg-transparent hover:text-gray-900'"
                    x-on:click="tab = '{{ $tab }}'">
                    {{ $tab === 'overview' ? __('ecommerce.statistics.overview') : __('ecommerce.crm.' . $tab) }}
                </x-ui.button>
            @endforeach
        </x-ui.button-group>

    </div>
</div>
