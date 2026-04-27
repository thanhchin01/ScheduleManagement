/**
 * Dashboard Controller Module
 */
function ensureChartLoaded() {
    if (window.Chart) {
        return Promise.resolve(window.Chart);
    }

    return new Promise((resolve, reject) => {
        const existing = document.querySelector('script[data-chartjs]');

        if (existing) {
            existing.addEventListener('load', () => resolve(window.Chart), { once: true });
            existing.addEventListener('error', reject, { once: true });
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js';
        script.dataset.chartjs = 'true';
        script.async = true;
        script.addEventListener('load', () => resolve(window.Chart), { once: true });
        script.addEventListener('error', reject, { once: true });
        document.head.appendChild(script);
    });
}

const Dashboard = {
    async init() {
        try {
            await ensureChartLoaded();
        } catch (error) {
            console.error('Chart.js failed to load', error);
            return;
        }

        this.initRevenueChart();
        this.initCategoryChart();
    },

    initRevenueChart() {
        const el = document.getElementById('revenueChart');
        if (!el) return;

        new Chart(el, {
            type: 'bar',
            data: {
                labels: JSON.parse(el.dataset.labels),
                datasets: [{
                    label: 'Doanh thu (triệu đồng)',
                    data: JSON.parse(el.dataset.values),
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    borderColor: '#16a34a',
                    borderWidth: 2,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    },

    initCategoryChart() {
        const el = document.getElementById('categoryChart');
        if (!el) return;

        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(el.dataset.labels),
                datasets: [{
                    data: JSON.parse(el.dataset.values),
                    backgroundColor: ['#16a34a', '#3b82f6', '#f59e0b', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
};

document.addEventListener('DOMContentLoaded', () => Dashboard.init());
