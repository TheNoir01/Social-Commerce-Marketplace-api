(() => {
    const apiBase = '/api';
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');

    const tbody = document.getElementById('productsTbody');
    const listError = document.getElementById('listError');
    const reloadBtn = document.getElementById('reloadProductsBtn');

    const openCreateModalBtn = document.getElementById('openCreateModalBtn');
    const createModalEl = document.getElementById('createProductModal');
    const createForm = document.getElementById('createProductForm');
    const createFormError = document.getElementById('createFormError');
    const createSubmitBtn = document.getElementById('createSubmitBtn');

    const editModalEl = document.getElementById('editProductModal');
    const editForm = document.getElementById('editProductForm');
    const editFormError = document.getElementById('editFormError');
    const editSubmitBtn = document.getElementById('editSubmitBtn');

    const createModal = new bootstrap.Modal(createModalEl);
    const editModal = new bootstrap.Modal(editModalEl);

    function setListLoading(isLoading) {
        if (isLoading) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Loading products...</td>
                </tr>
            `;
        }
    }

    function showListError(message) {
        listError.classList.remove('d-none');
        listError.textContent = message;
    }

    function hideListError() {
        listError.classList.add('d-none');
        listError.textContent = '';
    }

    function showFormError(el, message) {
        el.classList.remove('d-none');
        el.textContent = message;
    }

    function hideFormError(el) {
        el.classList.add('d-none');
        el.textContent = '';
    }

    function validatePayload(payload) {
        if (!payload.name || payload.name.trim().length === 0) {
            return 'Name is required.';
        }

        if (Number.isNaN(Number(payload.price)) || Number(payload.price) < 0) {
            return 'Price must be a number and cannot be negative.';
        }

        if (!Number.isInteger(Number(payload.stock)) || Number(payload.stock) < 0) {
            return 'Stock must be an integer and cannot be negative.';
        }

        return null;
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
            const message = json.message || 'Request gagal.';
            throw new Error(message);
        }

        return json;
    }

    function parseProducts(responseJson) {
        if (!responseJson || !responseJson.data) {
            return [];
        }

        if (Array.isArray(responseJson.data)) {
            return responseJson.data;
        }

        if (Array.isArray(responseJson.data.data)) {
            return responseJson.data.data;
        }

        return [];
    }

    function renderProducts(products) {
        if (!products.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Belum ada produk.</td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = products
            .map((product, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(product.name ?? '-')}</td>
                    <td>Rp ${formatNumber(product.price)}</td>
                    <td>${escapeHtml(product.description ?? '-')}</td>
                    <td>${product.stock ?? 0}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary" data-action="edit" data-id="${product.id}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${product.id}">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `)
            .join('');
    }

    function formatNumber(value) {
        const number = Number(value ?? 0);
        return number.toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    async function loadProducts() {
        hideListError();
        setListLoading(true);

        try {
            const res = await apiRequest('/products');
            const products = parseProducts(res);
            renderProducts(products);
        } catch (error) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">Gagal memuat data.</td>
                </tr>
            `;
            showListError(error.message);
        }
    }

    function getFormPayload(formEl) {
        const formData = new FormData(formEl);

        return {
            name: String(formData.get('name') || '').trim(),
            price: Number(formData.get('price')),
            description: String(formData.get('description') || '').trim(),
            stock: Number(formData.get('stock')),
        };
    }

    openCreateModalBtn.addEventListener('click', () => {
        createForm.reset();
        hideFormError(createFormError);
        createModal.show();
    });

    reloadBtn.addEventListener('click', loadProducts);

    createForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideFormError(createFormError);

        const payload = getFormPayload(createForm);
        const validationError = validatePayload(payload);
        if (validationError) {
            showFormError(createFormError, validationError);
            return;
        }

        createSubmitBtn.disabled = true;
        createSubmitBtn.textContent = 'Saving...';

        try {
            await apiRequest('/products', 'POST', payload);
            createModal.hide();
            await loadProducts();
        } catch (error) {
            showFormError(createFormError, error.message);
        } finally {
            createSubmitBtn.disabled = false;
            createSubmitBtn.textContent = 'Simpan';
        }
    });

    tbody.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) {
            return;
        }

        const action = button.getAttribute('data-action');
        const id = button.getAttribute('data-id');

        if (!id) {
            return;
        }

        if (action === 'edit') {
            hideFormError(editFormError);

            const row = button.closest('tr');
            const cells = row?.querySelectorAll('td');

            editForm.elements.namedItem('id').value = id;
            editForm.elements.namedItem('name').value = cells?.[1]?.textContent?.trim() || '';
            editForm.elements.namedItem('price').value = (cells?.[2]?.textContent || '0').replace(/[^0-9.,]/g, '').replace(/\./g, '').replace(',', '.');
            editForm.elements.namedItem('description').value = cells?.[3]?.textContent?.trim() === '-' ? '' : (cells?.[3]?.textContent?.trim() || '');
            editForm.elements.namedItem('stock').value = cells?.[4]?.textContent?.trim() || '0';

            editModal.show();
        }

        if (action === 'delete') {
            const confirmed = window.confirm('Hapus produk ini?');
            if (!confirmed) {
                return;
            }

            hideListError();

            try {
                await apiRequest(`/products/${id}`, 'DELETE');
                await loadProducts();
            } catch (error) {
                showListError(error.message);
            }
        }
    });

    editForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideFormError(editFormError);

        const id = editForm.elements.namedItem('id').value;
        const payload = getFormPayload(editForm);

        const validationError = validatePayload(payload);
        if (validationError) {
            showFormError(editFormError, validationError);
            return;
        }

        editSubmitBtn.disabled = true;
        editSubmitBtn.textContent = 'Updating...';

        try {
            await apiRequest(`/products/${id}`, 'PUT', payload);
            editModal.hide();
            await loadProducts();
        } catch (error) {
            showFormError(editFormError, error.message);
        } finally {
            editSubmitBtn.disabled = false;
            editSubmitBtn.textContent = 'Update';
        }
    });

    loadProducts();
})();
