@extends('layouts.app')

@section('title', 'Seller Product Management')
@section('page_title', 'Product Management')

@section('content')
    <div class="card card-modern">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h5 class="mb-1">Products</h5>
                    <p class="text-secondary mb-0">Manage your product catalog using API integration.</p>
                </div>
                <button class="btn btn-primary" id="openCreateModalBtn">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Produk
                </button>
            </div>

            <div class="alert alert-info d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2" role="alert">
                <div>
                    API membutuhkan bearer token Sanctum. Token diambil dari <code>localStorage.auth_token</code>.
                </div>
                <button class="btn btn-sm btn-outline-primary" id="reloadProductsBtn">Reload</button>
            </div>

            <div id="listError" class="alert alert-danger d-none" role="alert"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="productsTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Stock</th>
                            <th style="width: 180px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="productsTbody">
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Loading products...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createProductForm" novalidate>
                    <div class="modal-body">
                        <div id="createFormError" class="alert alert-danger d-none" role="alert"></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required maxlength="255">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" name="price" required min="0" step="0.01">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" required min="0" step="1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="createSubmitBtn">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editProductForm" novalidate>
                    <input type="hidden" name="id">
                    <div class="modal-body">
                        <div id="editFormError" class="alert alert-danger d-none" role="alert"></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required maxlength="255">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" name="price" required min="0" step="0.01">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" required min="0" step="1">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="editSubmitBtn">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/seller-products.js') }}"></script>
@endpush
