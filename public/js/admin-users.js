(() => {
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');

    const usersTbodyEl = document.getElementById('usersTbody');
    const usersErrorEl = document.getElementById('usersError');
    const reloadUsersBtnEl = document.getElementById('reloadUsersBtn');

    function showError(message) {
        usersErrorEl.classList.remove('d-none');
        usersErrorEl.textContent = message;
    }

    function hideError() {
        usersErrorEl.classList.add('d-none');
        usersErrorEl.textContent = '';
    }

    function setLoading() {
        usersTbodyEl.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-secondary py-4">Loading users...</td>
            </tr>
        `;
    }

    async function apiRequest(path, method = 'GET') {
        if (!token) {
            throw new Error('Token tidak ditemukan. Simpan token login ke localStorage.auth_token terlebih dahulu.');
        }

        const response = await fetch(`/api${path}`, {
            method,
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`,
            },
        });

        const json = await response.json().catch(() => ({}));

        if (!response.ok || json.success === false) {
            throw new Error(json.message || 'Request gagal.');
        }

        return json;
    }

    function roleBadgeClass(role) {
        switch (role) {
            case 'admin':
                return 'text-bg-danger';
            case 'seller':
                return 'text-bg-primary';
            case 'buyer':
                return 'text-bg-success';
            default:
                return 'text-bg-secondary';
        }
    }

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function formatDate(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return '-';
        }

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });
    }

    function parseUsers(response) {
        if (Array.isArray(response?.data?.data)) {
            return response.data.data;
        }

        if (Array.isArray(response?.data)) {
            return response.data;
        }

        return [];
    }

    function renderUsers(users) {
        if (!users.length) {
            usersTbodyEl.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Belum ada user.</td>
                </tr>
            `;
            return;
        }

        usersTbodyEl.innerHTML = users
            .map((user, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(user.name || '-')}</td>
                    <td>${escapeHtml(user.email || '-')}</td>
                    <td><span class="badge ${roleBadgeClass(user.role)}">${escapeHtml(user.role || '-')}</span></td>
                    <td>${formatDate(user.created_at)}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${user.id}">
                            Delete
                        </button>
                    </td>
                </tr>
            `)
            .join('');
    }

    async function loadUsers() {
        hideError();
        setLoading();

        try {
            const response = await apiRequest('/admin/users');
            const users = parseUsers(response);
            renderUsers(users);
        } catch (error) {
            usersTbodyEl.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger py-4">Gagal memuat users.</td>
                </tr>
            `;
            showError(error.message);
        }
    }

    reloadUsersBtnEl.addEventListener('click', loadUsers);

    usersTbodyEl.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action="delete"]');
        if (!button) {
            return;
        }

        const userId = Number(button.getAttribute('data-id'));
        if (!userId) {
            return;
        }

        const confirmed = window.confirm('Hapus user ini?');
        if (!confirmed) {
            return;
        }

        hideError();
        button.disabled = true;
        button.textContent = 'Deleting...';

        try {
            await apiRequest(`/admin/users/${userId}`, 'DELETE');
            await loadUsers();
        } catch (error) {
            showError(error.message);
        } finally {
            button.disabled = false;
            button.textContent = 'Delete';
        }
    });

    loadUsers();
})();
