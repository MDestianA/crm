@props(['dashboardData'])
@php
    $chart = [
        'categories' => $dashboardData['categories'],
        'tabs' => ['overview', 'contacts', 'activities', 'completedTasks'],
        'labels' => ['contacts' => __('ecommerce.crm.contacts'), 'activities' => __('ecommerce.crm.activities'), 'completedTasks' => __('ecommerce.crm.completedTasks')],
        'contacts' => $dashboardData['contacts'],
        'activities' => $dashboardData['activities'],
        'completedTasks' => $dashboardData['completedTasks'],
    ];
@endphp
<div x-data="{
        tab: 'overview',
        init() {
            this.$watch('tab', () => this.push());
        },
        push() {
            this.$refs.chart.dispatchEvent(new CustomEvent('chart-update', { detail: { tab: this.tab } }));
        },
    }"
    class="rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-5 sm:px-6 sm:pt-6">
    <x-main.dashboard.ecommerce.statistics-chart.card-header :tabs="$chart['tabs']" />

    <div class="custom-scrollbar max-w-full overflow-x-auto">
        <div class="min-w-250 xl:min-w-full">
            <div x-ref="chart" data-dashboard-chart="ecommerce-statistics" data-config="{{ json_encode($chart) }}"></div>
        </div>
    </div>
</div>
