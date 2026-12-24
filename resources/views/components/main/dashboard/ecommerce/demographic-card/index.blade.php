@props(['dashboardData'])
@php
    $statuses = $dashboardData['customerStatuses'];
@endphp
<div class="h-full rounded-2xl border border-gray-200 bg-white p-5 sm:p-6">
    <x-main.dashboard.ecommerce.demographic-card.card-header />

        <div data-dashboard-chart="crm-customer-status" data-config="{{ json_encode(['labels' => [__('customer.status.active'), __('customer.status.inactive'), __('customer.status.prospect')], 'series' => array_values($statuses)]) }}"></div>

    <div class="flex flex-col gap-3">
        @foreach (['Active', 'Inactive', 'Prospect'] as $status)
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-600">{{ __('customer.status.' . strtolower($status)) }}</span>
                <span class="font-semibold text-gray-800">{{ $statuses[$status] }}</span>
            </div>
        @endforeach
    </div>
</div>
