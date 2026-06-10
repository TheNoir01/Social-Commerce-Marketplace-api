@extends('layouts.app')

@section('title', 'Admin User Management')
@section('page_title', 'User Management')

@section('content')
    <div class="card card-modern">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h5 class="mb-1">Users</h5>
                    <p class="text-secondary mb-0">Kelola data pengguna marketplace.</p>
                </div>
                <button class="btn btn-outline-primary" id="reloadUsersBtn">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Reload
                </button>
            </div>

            <div id="usersError" class="alert alert-danger d-none" role="alert"></div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="usersTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="usersTbody">
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Loading users...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-users.js') }}"></script>
@endpush
