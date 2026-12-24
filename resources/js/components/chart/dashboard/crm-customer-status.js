import { mountChart, readConfig } from '../helpers';

export default (el) => {
    const { labels, series } = readConfig(el);

    mountChart(el, (dark) => ({
        series,
        labels,
        colors: ['#12B76A', '#F04438', '#F79009'],
        chart: { type: 'donut', height: 210, fontFamily: 'Outfit, sans-serif' },
        legend: {
            show: true,
            position: 'bottom',
            labels: { colors: dark ? '#D0D5DD' : '#475467' },
        },
        dataLabels: { enabled: true },
        stroke: { colors: [dark ? '#1D2939' : '#FFFFFF'] },
        tooltip: { y: { formatter: (value) => value } },
        plotOptions: { pie: { donut: { size: '62%' } } },
    }));
};
