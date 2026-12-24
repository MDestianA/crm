import { areaTooltip, mountChart, readConfig } from '../helpers';

export default (el) => {
    const { categories, labels, contacts, activities, completedTasks } = readConfig(el);
    const state = { tab: 'overview' };

    const seriesFor = () => {
        if (state.tab === 'activities') return [{ name: labels.activities, data: activities }];
        if (state.tab === 'contacts') return [{ name: labels.contacts, data: contacts }];
        if (state.tab === 'completedTasks') return [{ name: labels.completedTasks, data: completedTasks }];

        return [
            { name: labels.contacts, data: contacts },
            { name: labels.activities, data: activities },
            { name: labels.completedTasks, data: completedTasks },
        ];
    };
    const colorsFor = () => (state.tab === 'activities' ? ['#465FFF'] : state.tab === 'contacts' ? ['#12B76A'] : state.tab === 'completedTasks' ? ['#9CB9FF'] : ['#12B76A', '#465FFF', '#9CB9FF']);

    const build = (dark) => ({
        series: seriesFor(),
        legend: { show: false },
        colors: colorsFor(),
        chart: { fontFamily: 'Outfit, sans-serif', height: 310, type: 'area', toolbar: { show: false } },
        stroke: { curve: 'straight', width: state.tab === 'overview' ? [2, 2, 2] : [2] },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.55, opacityTo: 0 } },
        markers: { size: 0, strokeColors: '#fff', strokeWidth: 2, hover: { size: 6 } },
        grid: { borderColor: dark ? '#1E2640' : '#F3F4F6', strokeDashArray: 0, xaxis: { lines: { show: false } }, yaxis: { lines: { show: true } } },
        dataLabels: { enabled: false },
        tooltip: { enabled: true, shared: true, intersect: false, custom: areaTooltip },
        xaxis: {
            type: 'category',
            categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            crosshairs: {
                show: true,
                width: 2,
                position: 'back',
                opacity: 1,
                stroke: { width: 0, color: 'none' },
                fill: { type: 'gradient', gradient: { colorFrom: dark ? 'rgba(255, 255, 255, 0.1)' : '#ffffff', colorTo: '#9CB9FF', stops: [0, 100], opacityFrom: 1, opacityTo: 1 } },
            },
            tooltip: { enabled: false },
            labels: { style: { fontSize: '12px', fontFamily: 'Outfit, sans-serif', colors: dark ? '#94A3B8' : '#6B7280' } },
        },
        yaxis: {
            labels: { style: { fontSize: '12px', fontFamily: 'Outfit, sans-serif', colors: dark ? '#94A3B8' : '#6B7280' } },
            title: { text: '', style: { fontSize: '0px' } },
        },
    });

    const chart = mountChart(el, build);

    // The header (tabs / date range) lives in the card's Alpine scope and dispatches `chart-update`.
    el.addEventListener('chart-update', (event) => {
        state.tab = event.detail.tab;
        chart.updateOptions(build(document.documentElement.classList.contains('dark')));
    });
};
