@php
    $currentRole = auth()->user()->role ?? null;

    $sellerMenu = [
        ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => route('dashboard')],
        ['label' => 'Products', 'icon' => 'bi-box-seam', 'url' => Route::has('seller.products.index') ? route('seller.products.index') : '#'],
        ['label' => 'Orders', 'icon' => 'bi-receipt', 'url' => Route::has('seller.orders.index') ? route('seller.orders.index') : '#'],
        ['label' => 'Chat', 'icon' => 'bi-chat-dots', 'url' => Route::has('seller.chat.index') ? route('seller.chat.index') : '#'],
        ['label' => 'Reviews', 'icon' => 'bi-star', 'url' => Route::has('seller.reviews.index') ? route('seller.reviews.index') : '#'],
    ];

    $adminMenu = [
        ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => Route::has('admin.dashboard.index') ? route('admin.dashboard.index') : route('dashboard')],
        ['label' => 'Users', 'icon' => 'bi-people', 'url' => Route::has('admin.users.index') ? route('admin.users.index') : '#'],
        ['label' => 'Products', 'icon' => 'bi-box-seam', 'url' => '#'],
        ['label' => 'Orders', 'icon' => 'bi-receipt', 'url' => '#'],
        ['label' => 'Monitoring', 'icon' => 'bi-activity', 'url' => '#'],
    ];

    $menus = $currentRole === 'admin' ? $adminMenu : ($currentRole === 'seller' ? $sellerMenu : []);
@endphp

<aside class="sidebar" id="appSidebar">
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <i class="bi bi-shop"></i>
        <span>Social Commerce</span>
    </div>

    <div class="px-3 py-3 border-bottom border-secondary-subtle text-white-50 small text-uppercase">
        Role: {{ strtoupper($currentRole) }}
    </div>

    <ul class="nav flex-column p-3 gap-1">
        @foreach ($menus as $menu)
            @php
                $active = request()->url() === $menu['url'];
            @endphp

            <li class="nav-item">
                <a href="{{ $menu['url'] }}"
                   class="nav-link d-flex align-items-center gap-2 rounded {{ $active ? 'text-bg-primary' : 'text-white-50' }}">
                    <i class="bi {{ $menu['icon'] }}"></i>
                    <span>{{ $menu['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</aside>
