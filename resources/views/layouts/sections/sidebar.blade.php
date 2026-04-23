@php
    $segment1 = request()->segment(1);
    $segment2 = request()->segment(3);
@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('image_bucket/Setting/company_logo.png') }}" alt="logo" style="height: 55px; max-width: 160px;">
            </span>
            {{-- <span class="app-brand-text demo menu-text fw-semibold ms-2">Materialize</span> --}}
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M8.47365 11.7183C8.11707 12.0749 8.11707 12.6531 8.47365 13.0097L12.071 16.607C12.4615 16.9975 12.4615 17.6305 12.071 18.021C11.6805 18.4115 11.0475 18.4115 10.657 18.021L5.83009 13.1941C5.37164 12.7356 5.37164 11.9924 5.83009 11.5339L10.657 6.707C11.0475 6.31653 11.6805 6.31653 12.071 6.707C12.4615 7.09747 12.4615 7.73053 12.071 8.121L8.47365 11.7183Z"
                    fill-opacity="0.9" />
                <path
                    d="M14.3584 11.8336C14.0654 12.1266 14.0654 12.6014 14.3584 12.8944L18.071 16.607C18.4615 16.9975 18.4615 17.6305 18.071 18.021C17.6805 18.4115 17.0475 18.4115 16.657 18.021L11.6819 13.0459C11.3053 12.6693 11.3053 12.0587 11.6819 11.6821L16.657 6.707C17.0475 6.31653 17.6805 6.31653 18.071 6.707C18.4615 7.09747 18.4615 7.73053 18.071 8.121L14.3584 11.8336Z"
                    fill-opacity="0.4" />
            </svg>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Page -->
        <li class="menu-item {{ $segment1 == 'dashboard' ? 'active' : '' }}">
            <a href="{{ route('dashboard.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                <div data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'items' ? 'active' : '' }}">
            <a href="{{ route('items.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-box-3-line"></i>
                <div data-i18n="Items">Items</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'low-stock-alerts' ? 'active' : '' }}">
            <a href="{{ route('items.low-stock-alerts') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-alarm-warning-line"></i>
                <div data-i18n="Low Stock Alerts">Low Stock Alerts</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'vendor' ? 'active' : '' }}">
            <a href="{{ route('vendor.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-store-2-line"></i>
                <div data-i18n="Vendor">Vendor</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'purchase-order' ? 'active' : '' }}">
            <a href="{{ route('purchase-order.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-sticky-note-add-line"></i>
                <div data-i18n="purchase-order">Purchase Order</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'orders' ? 'active' : '' }}">
            <a href="{{ route('orders.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-receipt-line"></i>
                <div data-i18n="orders">Orders</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'stock-movements' ? 'active' : '' }}">
            <a href="{{ route('stock-movements.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-truck-line"></i>
                <div data-i18n="stock-movements">Stock Movements</div>
            </a>
        </li>
        <li class="menu-item {{ $segment1 == 'amazon-stock-movements' ? 'active' : '' }}">
            <a href="{{ route('amazon-stock-movements.index') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-amazon-line"></i>
                <div data-i18n="amazon-stock-movements">Amazon Stock Movements</div>
            </a>
        </li>
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
        <i class="ri ri-menu-line icon-base"></i>
        <i class="ri ri-arrow-right-s-line icon-base"></i>
    </a>
</div>
