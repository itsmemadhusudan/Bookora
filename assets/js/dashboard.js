document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.querySelector('[data-sidebar]');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    var salesChart = document.getElementById('salesChart');
    if (salesChart && window.Chart) {
        new Chart(salesChart, {
            type: 'line',
            data: {
                labels: JSON.parse(salesChart.dataset.labels || '[]'),
                datasets: [{
                    label: 'Sales',
                    data: JSON.parse(salesChart.dataset.values || '[]'),
                    borderColor: '#2D8A62',
                    backgroundColor: 'rgba(45, 138, 98, 0.12)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    var statusChart = document.getElementById('statusChart');
    if (statusChart && window.Chart) {
        new Chart(statusChart, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(statusChart.dataset.labels || '[]'),
                datasets: [{
                    data: JSON.parse(statusChart.dataset.values || '[]'),
                    backgroundColor: ['#D99A32', '#2F6FAD', '#2D8A62', '#D94F4F', '#233B5D']
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    }
});
