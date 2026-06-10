@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Orders</p>
                <h3 class="mb-0">1,245</h3>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Products</p>
                <h3 class="mb-0">320</h3>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Total Revenue</p>
                <h3 class="mb-0">Rp 128.500.000</h3>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern p-3">
                <p class="text-secondary small mb-1">Unread Chats</p>
                <h3 class="mb-0">18</h3>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card card-modern p-4 h-100">
                <h5 class="mb-3">Recent Orders</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-1201</td>
                                <td>Andi Saputra</td>
                                <td><span class="badge text-bg-warning">Pending</span></td>
                                <td>Rp 350.000</td>
                            </tr>
                            <tr>
                                <td>#ORD-1202</td>
                                <td>Siti Aminah</td>
                                <td><span class="badge text-bg-info">Shipped</span></td>
                                <td>Rp 780.000</td>
                            </tr>
                            <tr>
                                <td>#ORD-1203</td>
                                <td>Fahri Maulana</td>
                                <td><span class="badge text-bg-success">Completed</span></td>
                                <td>Rp 120.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card card-modern p-4 h-100">
                <h5 class="mb-3">Quick Notes</h5>
                <p class="text-secondary mb-2">- Pastikan stok produk selalu update.</p>
                <p class="text-secondary mb-2">- Balas chat customer maksimal 1 jam.</p>
                <p class="text-secondary mb-0">- Pantau rating untuk produk terlaris.</p>
            </div>
        </div>
    </div>
@endsection
