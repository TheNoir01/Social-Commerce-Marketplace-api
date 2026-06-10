(() => {
    const token = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');

    const productSelectEl = document.getElementById('productSelect');
    const reloadReviewsBtnEl = document.getElementById('reloadReviewsBtn');
    const reviewErrorEl = document.getElementById('reviewError');
    const reviewsContainerEl = document.getElementById('reviewsContainer');
    const reviewsLoadingEl = document.getElementById('reviewsLoading');
    const reviewsSummaryEl = document.getElementById('reviewsSummary');
    const summaryProductNameEl = document.getElementById('summaryProductName');
    const summaryAverageRatingEl = document.getElementById('summaryAverageRating');

    let productsState = [];

    function showError(message) {
        reviewErrorEl.classList.remove('d-none');
        reviewErrorEl.textContent = message;
    }

    function hideError() {
        reviewErrorEl.classList.add('d-none');
        reviewErrorEl.textContent = '';
    }

    function setLoading(message = 'Loading...') {
        reviewsLoadingEl.classList.remove('d-none');
        reviewsLoadingEl.textContent = message;
    }

    function hideLoading() {
        reviewsLoadingEl.classList.add('d-none');
    }

    async function apiRequest(path) {
        if (!token) {
            throw new Error('Token tidak ditemukan. Simpan token login ke localStorage.auth_token terlebih dahulu.');
        }

        const response = await fetch(`/api${path}`, {
            method: 'GET',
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

    function escapeHtml(value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function renderStars(rating) {
        const safeRating = Number(rating || 0);
        let stars = '';

        for (let i = 1; i <= 5; i++) {
            stars += `<i class="bi ${i <= safeRating ? 'bi-star-fill text-warning' : 'bi-star text-secondary'}"></i>`;
        }

        return stars;
    }

    function getProductsFromResponse(response) {
        if (Array.isArray(response?.data?.data)) {
            return response.data.data;
        }
        if (Array.isArray(response?.data)) {
            return response.data;
        }
        return [];
    }

    function renderProductSelect(products) {
        const options = [
            '<option value="">Pilih produk...</option>',
            ...products.map((product) => `<option value="${product.id}">${escapeHtml(product.name || `Product #${product.id}`)}</option>`),
        ];

        productSelectEl.innerHTML = options.join('');
    }

    function getReviewsFromResponse(response) {
        const payload = response?.data || {};
        const paginated = payload?.reviews?.data;

        return {
            average: Number(payload.average_rating || 0),
            reviews: Array.isArray(paginated) ? paginated : [],
        };
    }

    function renderReviewCards(reviews, productName) {
        if (!reviews.length) {
            reviewsContainerEl.innerHTML = `
                <div class="col-12">
                    <div class="card card-modern">
                        <div class="card-body text-secondary text-center py-4">Belum ada review untuk produk ini.</div>
                    </div>
                </div>
            `;
            return;
        }

        reviewsContainerEl.innerHTML = reviews
            .map((review) => {
                const reviewer = review.user?.name || 'Anonymous';
                const comment = review.comment || '-';
                return `
                    <div class="col-12 col-lg-6">
                        <div class="card card-modern h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="fw-semibold">${escapeHtml(productName)}</div>
                                    <small class="text-secondary">${new Date(review.created_at).toLocaleDateString('id-ID')}</small>
                                </div>
                                <div class="mb-2">${renderStars(review.rating)} <span class="ms-1 small text-secondary">(${review.rating}/5)</span></div>
                                <div class="text-secondary"><strong>${escapeHtml(reviewer)}:</strong> ${escapeHtml(comment)}</div>
                            </div>
                        </div>
                    </div>
                `;
            })
            .join('');
    }

    async function loadProducts() {
        hideError();
        setLoading('Memuat daftar produk...');

        try {
            const response = await apiRequest('/products');
            productsState = getProductsFromResponse(response);
            renderProductSelect(productsState);
            setLoading('Pilih produk untuk menampilkan review.');
        } catch (error) {
            showError(error.message);
            setLoading('Gagal memuat produk.');
        }
    }

    async function loadReviewsByProductId(productId) {
        if (!productId) {
            reviewsSummaryEl.classList.add('d-none');
            reviewsContainerEl.innerHTML = '';
            setLoading('Pilih produk untuk menampilkan review.');
            return;
        }

        hideError();
        setLoading('Memuat review...');
        reviewsContainerEl.innerHTML = '';

        try {
            const response = await apiRequest(`/products/${productId}/reviews`);
            const { average, reviews } = getReviewsFromResponse(response);

            const product = productsState.find((item) => Number(item.id) === Number(productId));
            const productName = product?.name || `Product #${productId}`;

            summaryProductNameEl.textContent = productName;
            summaryAverageRatingEl.textContent = average.toFixed(2);
            reviewsSummaryEl.classList.remove('d-none');

            hideLoading();
            renderReviewCards(reviews, productName);
        } catch (error) {
            reviewsSummaryEl.classList.add('d-none');
            showError(error.message);
            setLoading('Gagal memuat review.');
        }
    }

    productSelectEl.addEventListener('change', (event) => {
        loadReviewsByProductId(event.target.value);
    });

    reloadReviewsBtnEl.addEventListener('click', () => {
        loadReviewsByProductId(productSelectEl.value);
    });

    loadProducts();
})();
