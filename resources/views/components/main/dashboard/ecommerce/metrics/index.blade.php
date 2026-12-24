@props(['dashboardData'])
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
    <x-main.dashboard.ecommerce.metrics.metric-card :title="__('ecommerce.metrics.customers')" :value="$dashboardData['customerTotal']">
        <x-slot:icon><x-svg.users /></x-slot:icon>
    </x-main.dashboard.ecommerce.metrics.metric-card>

    <x-main.dashboard.ecommerce.metrics.metric-card :title="__('ecommerce.crm.totalTasks')" :value="$dashboardData['taskTotal']">
        <x-slot:icon><x-svg.box /></x-slot:icon>
    </x-main.dashboard.ecommerce.metrics.metric-card>
</div>
