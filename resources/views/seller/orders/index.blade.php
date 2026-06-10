@extends('layouts.app')

@section('title', 'Seller Order Management')
@section('page_title', 'Order Management')

@section('content')
    <div class="card card-modern">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h5 class="mb-1">Seller Orders</h5>
                    <p class="text-secondary mb-0">Kelola status order dari pembeli untuk produk Anda.</p>
                </div>
                <button class="btn btn-outline-primary" id="reloadOrdersBtn">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Reload
                </button>
            </div>

            <div class="alert alert-info" role="alert">
                API menggunakan bearer token Sanctum dari <code>localStorage.auth_token</code>.
            </div>

            <div id="ordersError" class="alert alert-danger d-none" role="alert"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="ordersTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Order ID</th>
                            <th>Buyer</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th style="width: 330px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTbody">
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Loading orders...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="orderDetailBody">
                    <p class="text-secondary mb-0">Pilih order untuk melihat detail.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/seller-orders.js') }}"></script>
@endpush
