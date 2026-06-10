@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Admin Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Users</p>
                <h3 class="mb-0" id="totalUsers">0</h3>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Products</p>
                <h3 class="mb-0" id="totalProducts">0</h3>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Orders</p>
                <h3 class="mb-0" id="totalOrders">0</h3>
            </div>
        </div>
    </div>

    <div id="dashboardError" class="alert alert-danger d-none" role="alert"></div>

    <div class="row g-3">
        <div class="col-12 col-xl-5">
            <div class="card card-modern p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Order Status Overview</h5>
                    <span class="badge text-bg-light border">Chart.js</span>
                </div>
                <div style="min-height: 320px;">
                    <canvas id="ordersStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card card-modern p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Aktivitas Terbaru</h5>
                    <button class="btn btn-sm btn-outline-primary" id="reloadDashboardBtn">Reload</button>
                </div>
                <div id="activitiesLoading" class="text-secondary mb-3">Loading activities...</div>
                <ul class="list-group list-group-flush" id="latestActivitiesList"></ul>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endpush
