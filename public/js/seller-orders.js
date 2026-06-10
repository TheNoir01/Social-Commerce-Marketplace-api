(() => {
    const apiBase = '/api';
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');

    const ordersTbody = document.getElementById('ordersTbody');
    const ordersError = document.getElementById('ordersError');
    const reloadOrdersBtn = document.getElementById('reloadOrdersBtn');

    const orderDetailModalEl = document.getElementById('orderDetailModal');
    const orderDetailBody = document.getElementById('orderDetailBody');
    const orderDetailModal = new bootstrap.Modal(orderDetailModalEl);

    let ordersState = [];

    const statusTransitions = {
        pending: ['processed'],
        processed: ['shipped'],
        shipped: ['completed'],
        completed: [],
    };

    function showError(message) {
        ordersError.classList.remove('d-none');
        ordersError.textContent = message;
    }

    function hideError() {
        ordersError.classList.add('d-none');
        ordersError.textContent = '';
    }

    function setLoading() {
        ordersTbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-secondary py-4">Loading orders...</td>
            </tr>
        `;
    }

    async function apiRequest(path, method = 'GET', body = null) {
        if (!token) {
            throw new Error('Token tidak ditemukan. Simpan token login ke localStorage.auth_token terlebih dahulu.');
        }

        const options = {
            method,
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(`${apiBase}${path}`, options);
        const json = await response.json().catch(() => ({}));

        if (!response.ok || json.success === false) {
            throw new Error(json.message || 'Request gagal.');
        }

        return json;
    }

    function getStatusBadgeClass(status) {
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

    function formatCurrency(value) {
        const number = Number(value ?? 0);
        return `Rp ${number.toLocaleString('id-ID')}`;
    }

    function parseOrders(json) {
        if (!json?.data) return [];
        if (Array.isArray(json.data)) return json.data;
        if (Array.isArray(json.data.data)) return json.data.data;
        return [];
    }

    function renderOrders(orders) {
        if (!orders.length) {
            ordersTbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Belum ada order.</td>
                </tr>
            `;
            return;
        }

        ordersTbody.innerHTML = orders
            .map((order, index) => {
                const allowed = statusTransitions[order.status] || [];
                const selectOptions = [
                    `<option value="">Ubah status...</option>`,
                    ...allowed.map((status) => `<option value="${status}">${status}</option>`),
                ].join('');

                return `
                    <tr>
                        <td>${index + 1}</td>
                        <td>#${order.id}</td>
                        <td>${escapeHtml(order.user?.name ?? '-') }</td>
                        <td>${formatCurrency(order.total_price)}</td>
                        <td><span class="badge ${getStatusBadgeClass(order.status)}">${order.status}</span></td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-outline-secondary" data-action="detail" data-id="${order.id}">Detail</button>
                                <select class="form-select form-select-sm" data-action="change-status" data-id="${order.id}" style="max-width: 170px;" ${allowed.length ? '' : 'disabled'}>
                                    ${selectOptions}
                                </select>
                                <button class="btn btn-sm btn-primary" data-action="submit-status" data-id="${order.id}" ${allowed.length ? '' : 'disabled'}>
                                    Update
                                </button>
                            </div>
                        </td>
                    </tr>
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

    function buildOrderDetailHtml(order) {
        const items = Array.isArray(order.items) ? order.items : [];

        const itemRows = items.length
            ? items
                .map((item) => `
                    <tr>
                        <td>${item.product?.name ?? '-'}</td>
                        <td>${item.quantity ?? 0}</td>
                        <td>${formatCurrency(item.price)}</td>
                        <td>${formatCurrency((Number(item.price || 0) * Number(item.quantity || 0)))}</td>
                    </tr>
                `)
                .join('')
            : '<tr><td colspan="4" class="text-center text-secondary py-3">Tidak ada item.</td></tr>';

        return `
            <div class="mb-3">
                <div class="d-flex flex-wrap gap-3">
                    <div><strong>Order ID:</strong> #${order.id}</div>
                    <div><strong>Buyer:</strong> ${escapeHtml(order.user?.name ?? '-')}</div>
                    <div><strong>Status:</strong> <span class="badge ${getStatusBadgeClass(order.status)}">${order.status}</span></div>
                    <div><strong>Total:</strong> ${formatCurrency(order.total_price)}</div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemRows}
                    </tbody>
                </table>
            </div>
        `;
    }

    async function loadOrders() {
        hideError();
        setLoading();

        try {
            const response = await apiRequest('/seller/orders');
            const orders = parseOrders(response);
            ordersState = orders;
            renderOrders(orders);
        } catch (error) {
            ordersTbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">Gagal memuat order.</td>
                </tr>
            `;
            showError(error.message);
        }
    }

    reloadOrdersBtn.addEventListener('click', loadOrders);

    ordersTbody.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.getAttribute('data-action');
        const id = Number(button.getAttribute('data-id'));

        if (!id) return;

        if (action === 'detail') {
            const order = ordersState.find((item) => Number(item.id) === id);
            if (!order) {
                showError('Order tidak ditemukan pada data lokal. Silakan reload.');
                return;
            }

            orderDetailBody.innerHTML = buildOrderDetailHtml(order);
            orderDetailModal.show();
        }

        if (action === 'submit-status') {
            const select = ordersTbody.querySelector(`select[data-action="change-status"][data-id="${id}"]`);
            const nextStatus = select?.value;

            if (!nextStatus) {
                showError('Pilih status baru terlebih dahulu.');
                return;
            }

            button.disabled = true;
            button.textContent = 'Updating...';
            hideError();

            try {
                await apiRequest(`/orders/${id}/status`, 'PUT', { status: nextStatus });
                await loadOrders();
            } catch (error) {
                showError(error.message);
            } finally {
                button.disabled = false;
                button.textContent = 'Update';
            }
        }
    });

    loadOrders();
})();
