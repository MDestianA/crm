@props(['dashboardData'])
@php
    $chart = [
        'categories' => $dashboardData['categories'],
        'data' => $dashboardData['customers'],
        'seriesName' => __('ecommerce.crm.customers'),
    ];
@endphp
<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-5 sm:px-6 sm:pt-6 sm:pb-5">
    <x-main.dashboard.ecommerce.monthly-sales-chart.card-header />
    <x-ui.scroll-area class="max-w-full">
        <div class="min-w-162.5 xl:min-w-full">
            <div data-dashboard-chart="ecommerce-monthly-sales" data-config="{{ json_encode($chart) }}"></div>
        </div>
    </x-ui.scroll-area>
</div>
