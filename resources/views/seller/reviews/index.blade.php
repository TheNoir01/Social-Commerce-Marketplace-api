@extends('layouts.app')

@section('title', 'Seller Review Monitoring')
@section('page_title', 'Review Monitoring')

@section('content')
    <div class="card card-modern mb-3">
        <div class="card-body d-flex flex-column flex-md-row gap-2 align-items-md-center justify-content-between">
            <div>
                <h5 class="mb-1">Review Produk</h5>
                <p class="text-secondary mb-0">Pilih produk untuk melihat rating dan komentar pembeli.</p>
            </div>

            <div class="d-flex gap-2 w-100 w-md-auto" style="max-width: 520px;">
                <select id="productSelect" class="form-select">
                    <option value="">Pilih produk...</option>
                </select>
                <button class="btn btn-outline-primary" id="reloadReviewsBtn" type="button">Reload</button>
            </div>
        </div>
    </div>

    <div id="reviewError" class="alert alert-danger d-none" role="alert"></div>

    <div id="reviewsSummary" class="mb-3 d-none">
        <div class="card card-modern">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div id="summaryProductName" class="fw-semibold"></div>
                <div>
                    Average Rating: <strong id="summaryAverageRating">0.00</strong>
                </div>
            </div>
        </div>
    </div>

    <div id="reviewsLoading" class="text-secondary text-center py-5">Pilih produk untuk menampilkan review.</div>

    <div class="row g-3" id="reviewsContainer"></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/seller-reviews.js') }}"></script>
@endpush
