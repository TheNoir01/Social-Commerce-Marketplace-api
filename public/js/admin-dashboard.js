(() => {
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
    const apiPath = '/api/admin/dashboard';

    const totalUsersEl = document.getElementById('totalUsers');
    const totalProductsEl = document.getElementById('totalProducts');
    const totalOrdersEl = document.getElementById('totalOrders');
    const latestActivitiesListEl = document.getElementById('latestActivitiesList');
    const activitiesLoadingEl = document.getElementById('activitiesLoading');
    const dashboardErrorEl = document.getElementById('dashboardError');
    const reloadBtn = document.getElementById('reloadDashboardBtn');

    let chartInstance = null;

    function showError(message) {
        dashboardErrorEl.classList.remove('d-none');
        dashboardErrorEl.textContent = message;
    }

    function hideError() {
        dashboardErrorEl.classList.add('d-none');
        dashboardErrorEl.textContent = '';
    }

    function setLoadingState() {
        activitiesLoadingEl.classList.remove('d-none');
        activitiesLoadingEl.textContent = 'Loading activities...';
        latestActivitiesListEl.innerHTML = '';
    }

    async function apiRequest() {
        if (!token) {
            throw new Error('Token tidak ditemukan. Simpan token login ke localStorage.auth_token terlebih dahulu.');
        }

        const response = await fetch(apiPath, {
            method: 'GET',
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
        });

        const json = await response.json().catch(() => ({}));

        if (!response.ok || json.success === false) {
            throw new Error(json.message || 'Gagal memuat dashboard.');
        }

        return json;
    }

    function renderTotals(totals) {
        totalUsersEl.textContent = Number(totals?.users || 0).toLocaleString('id-ID');
        totalProductsEl.textContent = Number(totals?.products || 0).toLocaleString('id-ID');
        totalOrdersEl.textContent = Number(totals?.orders || 0).toLocaleString('id-ID');
    }

    function renderChart(statusData) {
        const ctx = document.getElementById('ordersStatusChart');
        const labels = ['Pending', 'Processed', 'Shipped', 'Completed'];
        const values = [
            Number(statusData?.pending || 0),
            Number(statusData?.processed || 0),
            Number(statusData?.shipped || 0),
            Number(statusData?.completed || 0),
        ];

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Orders',
                        data: values,
                        backgroundColor: ['#f59e0b', '#6366f1', '#06b6d4', '#10b981'],
                        borderRadius: 8,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                    },
                },
            },
        });
    }

    function badgeClassForStatus(status) {
        switch (status) {
            case 'pending':
                return 'text-bg-warning';
            case 'processed':
                return 'text-bg-primary';
            case 'shipped':
                return 'text-bg-info';
            case 'completed':
                return 'text-bg-success';
            default:
                return 'text-bg-secondary';
        }
    }

    function renderActivities(activities) {
        activitiesLoadingEl.classList.add('d-none');

        if (!Array.isArray(activities) || activities.length === 0) {
            latestActivitiesListEl.innerHTML = '<li class="list-group-item text-secondary">Belum ada aktivitas.</li>';
            return;
        }

        latestActivitiesListEl.innerHTML = activities
            .map((activity) => {
                const statusBadge = activity.status
                    ? `<span class="badge ${badgeClassForStatus(activity.status)}">${activity.status}</span>`
                    : '<span class="badge text-bg-light border">info</span>';

                return `
                    <li class="list-group-item px-0 py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">${escapeHtml(activity.title || '-')}</div>
                                <div class="text-secondary small">${escapeHtml(activity.description || '-')}</div>
                                <div class="text-secondary small mt-1">${new Date(activity.created_at).toLocaleString('id-ID')}</div>
                            </div>
                            ${statusBadge}
                        </div>
                    </li>
                `;
            })
            .join('');
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    async function loadDashboard() {
        hideError();
        setLoadingState();

        try {
            const result = await apiRequest();
            const data = result.data || {};
            renderTotals(data.totals || {});
            renderChart(data.order_status_chart || {});
            renderActivities(data.latest_activities || []);
        } catch (error) {
            activitiesLoadingEl.classList.add('d-none');
            showError(error.message);
        }
    }

    reloadBtn?.addEventListener('click', loadDashboard);

    loadDashboard();
})();
