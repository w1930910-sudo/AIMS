@extends('layouts.master')
@section('title', 'Dashboard')

@push('css')
    <style>
        /* ── Hero Banner ── */
        .dashboard-hero {
            background: linear-gradient(135deg, #123458 0%, #1f6aa5 55%, #123458 100%);
            border: 0;
            border-radius: 1.25rem;
            color: #fff;
            overflow: hidden;
            position: relative;
        }

        .dashboard-hero::after {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 999px;
            content: '';
            height: 220px;
            position: absolute;
            right: -40px;
            top: -70px;
            width: 220px;
        }

        .hero-stat-card {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 1rem;
            min-height: 78px;
        }

        .hero-stat-label {
            color: rgba(255, 255, 255, 0.78);
            display: block;
            font-size: 0.8rem;
            margin-bottom: 0.35rem;
        }

        .hero-stat-value {
            color: #fff;
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.1;
            margin: 0;
        }

        /* ── Metric Cards ── */
        .metric-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(18, 52, 88, 0.08);
            height: 100%;
        }

        .metric-icon {
            align-items: center;
            border-radius: 14px;
            display: inline-flex;
            font-size: 1.25rem;
            height: 44px;
            justify-content: center;
            width: 44px;
        }

        .metric-icon.blue { background: #e3f2fd; color: #1565c0; }
        .metric-icon.green { background: #e8f5e9; color: #2e7d32; }
        .metric-icon.orange { background: #fff3e0; color: #ef6c00; }
        .metric-icon.red { background: #ffebee; color: #c62828; }

        /* ── Shared Dashboard Section Card ── */
        .dash-section {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(18, 52, 88, 0.07);
            overflow: hidden;
        }

        .dash-section .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,.06);
            padding: 1.25rem 1.5rem;
        }

        .dash-section .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: .15rem;
            color: #2c3e50;
        }

        .dash-section .section-subtitle {
            font-size: .8rem;
            color: #8094ae;
            margin-bottom: 0;
        }

        /* ── Top Selling Items ── */
        .top-sell-table thead th {
            background: #f8fafc;
            border-bottom: 2px solid #e9ecef;
            color: #64748b;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .5px;
            padding: .75rem 1rem;
            text-transform: uppercase;
        }

        .top-sell-table tbody tr {
            transition: all .2s ease;
        }

        .top-sell-table tbody tr:hover {
            background: #f1f5f9;
        }

        .top-sell-table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .top-sell-table .item-thumb {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e9ecef;
            flex-shrink: 0;
        }

        .top-sell-rank {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .8rem;
            flex-shrink: 0;
        }

        .top-sell-rank.rank-1 { background: linear-gradient(135deg, #ffd700, #ffb800); color: #7c5e00; }
        .top-sell-rank.rank-2 { background: linear-gradient(135deg, #c0c0c0, #a8a8a8); color: #4a4a4a; }
        .top-sell-rank.rank-3 { background: linear-gradient(135deg, #cd7f32, #b8722e); color: #fff; }
        .top-sell-rank.rank-other { background: #f1f5f9; color: #64748b; }

        .sold-bar {
            height: 6px;
            border-radius: 3px;
            background: #e9ecef;
            min-width: 60px;
            overflow: hidden;
        }

        .sold-bar-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, #123458, #1f6aa5);
            transition: width .6s ease;
        }

        .btn-view-item {
            padding: .3rem .75rem;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 600;
            border: 1.5px solid #123458;
            color: #123458;
            background: transparent;
            transition: all .2s ease;
        }

        .btn-view-item:hover {
            background: #123458;
            color: #fff;
        }

        /* ── Order Status Summary ── */
        .status-card-item {
            padding: .9rem 1rem;
            border-radius: 12px;
            transition: all .2s ease;
            border: 1px solid transparent;
        }

        .status-card-item:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        .status-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .status-icon-wrap.shipped   { background: #dcfce7; color: #16a34a; }
        .status-icon-wrap.pending    { background: #fef3c7; color: #d97706; }
        .status-icon-wrap.canceled   { background: #fee2e2; color: #dc2626; }
        .status-icon-wrap.unshipped  { background: #e0e7ff; color: #4f46e5; }
        .status-icon-wrap.other      { background: #f1f5f9; color: #64748b; }

        .status-progress {
            height: 5px;
            border-radius: 3px;
            background: #e9ecef;
            overflow: hidden;
            margin-top: .4rem;
        }

        .status-progress-fill {
            height: 100%;
            border-radius: 3px;
            transition: width .6s ease;
        }

        .status-progress-fill.shipped   { background: #16a34a; }
        .status-progress-fill.pending    { background: #d97706; }
        .status-progress-fill.canceled   { background: #dc2626; }
        .status-progress-fill.unshipped  { background: #4f46e5; }
        .status-progress-fill.other      { background: #94a3b8; }

        .status-count {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .status-percent {
            font-size: .72rem;
            color: #94a3b8;
            font-weight: 500;
        }

        /* ── Low Stock List ── */
        .low-stock-table thead th {
            background: #f8fafc;
            border-bottom: 2px solid #e9ecef;
            color: #64748b;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .5px;
            padding: .75rem 1rem;
            text-transform: uppercase;
        }

        .low-stock-table tbody tr {
            transition: all .2s ease;
        }

        .low-stock-table tbody tr:hover {
            background: #f1f5f9;
        }

        .low-stock-table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .low-stock-table .item-thumb {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #e9ecef;
            flex-shrink: 0;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .3rem .7rem;
            border-radius: 8px;
            font-size: .82rem;
            font-weight: 700;
        }

        .stock-badge.critical {
            background: #fef2f2;
            color: #dc2626;
        }

        .stock-badge.low {
            background: #fff7ed;
            color: #ea580c;
        }

        .stock-badge.medium {
            background: #fefce8;
            color: #ca8a04;
        }

        .low-stock-scroll {
            max-height: 420px;
            overflow-y: auto;
        }

        .low-stock-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .low-stock-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .urgency-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .urgency-dot.critical { background: #dc2626; animation: pulse-dot 1.5s infinite; }
        .urgency-dot.low { background: #f97316; }
        .urgency-dot.medium { background: #eab308; }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .5; transform: scale(1.4); }
        }

        .btn-stock-view {
            padding: .3rem .75rem;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 600;
            border: 1.5px solid #123458;
            color: #123458;
            background: transparent;
            transition: all .2s ease;
        }

        .btn-stock-view:hover {
            background: #123458;
            color: #fff;
        }

        /* ── Recent Orders ── */
        .recent-order-item {
            padding: .85rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            transition: all .2s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .recent-order-item:last-child { border-bottom: none; }

        .recent-order-item:hover { background: #f8fafc; }

        .order-date-chip {
            width: 48px;
            height: 48px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .order-date-chip .day {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .order-date-chip .month {
            font-size: .65rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            line-height: 1;
            margin-top: 2px;
        }

        .order-id-text {
            font-size: .82rem;
            font-weight: 600;
            color: #334155;
            font-family: 'Cascadia Code', 'Fira Code', monospace;
        }

        .order-time-text {
            font-size: .72rem;
            color: #94a3b8;
        }

        .order-status-chip {
            padding: .25rem .65rem;
            border-radius: 6px;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .3px;
        }

        .order-status-chip.shipped   { background: #dcfce7; color: #15803d; }
        .order-status-chip.pending    { background: #fef3c7; color: #a16207; }
        .order-status-chip.canceled   { background: #fee2e2; color: #b91c1c; }
        .order-status-chip.unshipped  { background: #e0e7ff; color: #3730a3; }
        .order-status-chip.other      { background: #f1f5f9; color: #475569; }

        .order-amount {
            font-size: .92rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
        }

        .empty-state {
            padding: 2.5rem 1rem;
            text-align: center;
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #f1f5f9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #94a3b8;
            margin-bottom: .75rem;
        }

        .empty-state-text {
            color: #94a3b8;
            font-size: .85rem;
            margin-bottom: 0;
        }
    </style>
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        {{-- ── Hero Banner ── --}}
        <div class="card dashboard-hero mb-4">
            <div class="card-body p-4 p-md-5 position-relative">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-primary mb-3">Dashboard Overview</span>
                        <h3 class="text-white mb-2">Inventory and Order Summary</h3>
                        <p class="mb-0 text-white">
                            View stock levels, order activity, top-selling products, and low-stock alerts in one place.
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="hero-stat-card p-3">
                                    <span class="hero-stat-label">Today Orders</span>
                                    <p class="hero-stat-value">{{ number_format($stats['today_orders']) }}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat-card p-3">
                                    <span class="hero-stat-label">Today Revenue</span>
                                    <p class="hero-stat-value">£{{ number_format($stats['today_revenue'], 2) }}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat-card p-3">
                                    <span class="hero-stat-label">Low Stock Items</span>
                                    <p class="hero-stat-value">{{ number_format($stats['low_stock_items']) }}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat-card p-3">
                                    <span class="hero-stat-label">Units Sold</span>
                                    <p class="hero-stat-value">{{ number_format($stats['total_units_sold']) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Metric Cards Row 1 ── --}}
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon blue"><i class="ri ri-box-3-line"></i></div>
                            <span class="badge bg-label-primary">{{ number_format($stats['active_items']) }} active</span>
                        </div>
                        <small class="text-muted d-block">Total Items</small>
                        <h3 class="mb-1">{{ number_format($stats['total_items']) }}</h3>
                        <p class="mb-0 text-muted">All catalog items currently available in the system.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon green"><i class="ri ri-receipt-line"></i></div>
                            <span class="badge bg-label-success">{{ number_format($stats['today_orders']) }} today</span>
                        </div>
                        <small class="text-muted d-block">Total Orders</small>
                        <h3 class="mb-1">{{ number_format($stats['total_orders']) }}</h3>
                        <p class="mb-0 text-muted">Combined order volume synced from Amazon.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon orange"><i class="ri ri-truck-line"></i></div>
                            <span class="badge bg-label-warning">{{ number_format($stats['today_shipped_orders']) }} today</span>
                        </div>
                        <small class="text-muted d-block">Shipped Orders</small>
                        <h3 class="mb-1">{{ number_format($stats['total_shipped_orders']) }}</h3>
                        <p class="mb-0 text-muted">Orders marked as shipped across the full order history.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon red"><i class="ri ri-alarm-warning-line"></i></div>
                            <span class="badge bg-label-danger">Below {{ $lowStockLimit }}</span>
                        </div>
                        <small class="text-muted d-block">Amazon Low Stock</small>
                        <h3 class="mb-1">{{ number_format($stats['low_stock_items']) }}</h3>
                        <p class="mb-0 text-muted">Items currently below the configured Amazon stock alert threshold.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Metric Cards Row 2 ── --}}
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <small class="text-muted d-block">Pending Orders</small>
                        <h4 class="mb-1">{{ number_format($stats['pending_orders']) }}</h4>
                        <p class="mb-0 text-muted">Orders still pending or unshipped.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <small class="text-muted d-block">Synced Orders</small>
                        <h4 class="mb-1">{{ number_format($stats['synced_orders']) }}</h4>
                        <p class="mb-0 text-muted">Orders with item details already synced.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <small class="text-muted d-block">Unsynced Orders</small>
                        <h4 class="mb-1">{{ number_format($stats['unsynced_orders']) }}</h4>
                        <p class="mb-0 text-muted">Orders still waiting for item sync.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <small class="text-muted d-block">Stock Position</small>
                        <h4 class="mb-1">{{ number_format($stats['total_amazon_stock']) }} Amazon</h4>
                        <p class="mb-0 text-muted">{{ number_format($stats['total_available_stock']) }} available local stock.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════ --}}
        {{-- ══  TOP SELLING ITEMS  +  ORDER STATUS SUMMARY       ══ --}}
        {{-- ═══════════════════════════════════════════════════════ --}}
        <div class="row g-4 mb-4">
            {{-- ── Top Selling Items ── --}}
            <div class="col-xl-8">
                <div class="card dash-section h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="section-title mb-0"><i class="ri ri-trophy-line me-2 text-warning"></i>Top Selling Items</h5>
                            <p class="section-subtitle mt-1">Ranked by total shipped quantity</p>
                        </div>
                        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="ri ri-arrow-right-up-line me-1"></i>View All
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table top-sell-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Units Sold</th>
                                    <th>Orders</th>
                                    <th>Amazon Stock</th>
                                    <th style="width:70px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $maxSold = $topSellingItems->max('units_sold') ?: 1; @endphp
                                @forelse ($topSellingItems as $index => $item)
                                    <tr>
                                        <td>
                                            <span class="top-sell-rank {{ $index < 3 ? 'rank-' . ($index + 1) : 'rank-other' }}">
                                                {{ $index + 1 }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->mainImage ?: asset('image_bucket/Setting/company_logo.png') }}"
                                                    alt="Item" class="item-thumb">
                                                <div>
                                                    <div class="fw-semibold text-dark" style="font-size:.88rem">
                                                        {{ \Illuminate\Support\Str::limit($item->item_name ?: 'Unknown Item', 22, '...') }}
                                                    </div>
                                                    <small class="text-muted" style="font-size:.72rem">{{ $item->ASIN ?: '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <code style="font-size:.78rem;background:#f1f5f9;padding:2px 8px;border-radius:6px;color:#475569">
                                                {{ $item->SellerSKU ?: '-' }}
                                            </code>
                                        </td>
                                        <td>
                                            <div class="fw-semibold" style="font-size:.88rem">{{ number_format((int) $item->units_sold) }}</div>
                                            <div class="sold-bar mt-1">
                                                <div class="sold-bar-fill" style="width: {{ min(((int)$item->units_sold / $maxSold) * 100, 100) }}%"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-medium" style="font-size:.88rem">{{ number_format((int) $item->total_orders) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge {{ ((int)($item->amazon_stock ?? 0)) < $lowStockLimit ? 'bg-label-danger' : 'bg-label-success' }}" style="font-size:.78rem">
                                                {{ number_format((int) ($item->amazon_stock ?? 0)) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if ($item->item_id)
                                                <a href="{{ route('items.show', encrypt($item->item_id)) }}"
                                                    class="btn-view-item text-decoration-none">View</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <div class="empty-state-icon"><i class="ri ri-bar-chart-grouped-line"></i></div>
                                                <p class="empty-state-text">No sales data available yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ── Order Status Summary ── --}}
            <div class="col-xl-4">
                <div class="card dash-section h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="section-title mb-0"><i class="ri ri-pie-chart-2-line me-2 text-info"></i>Order Status</h5>
                            <p class="section-subtitle mt-1">Current order distribution</p>
                        </div>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="ri ri-arrow-right-up-line me-1"></i>View
                        </a>
                    </div>
                    <div class="card-body p-2">
                        @php
                            $totalOrders = $orderStatusSummary->sum('total') ?: 1;
                        @endphp
                        @forelse ($orderStatusSummary as $status)
                            @php
                                $rawStatus = strtolower(trim($status->OrderStatus ?: 'other'));
                                $statusKey = match(true) {
                                    str_contains($rawStatus, 'ship') && !str_contains($rawStatus, 'unship') => 'shipped',
                                    str_contains($rawStatus, 'pending') => 'pending',
                                    str_contains($rawStatus, 'cancel') => 'canceled',
                                    str_contains($rawStatus, 'unship') => 'unshipped',
                                    default => 'other',
                                };
                                $statusIcon = match($statusKey) {
                                    'shipped' => 'ri-truck-line',
                                    'pending' => 'ri-time-line',
                                    'canceled' => 'ri-close-circle-line',
                                    'unshipped' => 'ri-inbox-unarchive-line',
                                    default => 'ri-question-line',
                                };
                                $pct = round(($status->total / $totalOrders) * 100, 1);
                            @endphp
                            <div class="status-card-item mb-1">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="status-icon-wrap {{ $statusKey }}">
                                        <i class="ri {{ $statusIcon }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold" style="font-size:.88rem;color:#334155">{{ $status->OrderStatus ?: 'Unknown' }}</span>
                                            <div class="text-end">
                                                <span class="status-count">{{ number_format($status->total) }}</span>
                                                <span class="status-percent ms-1">({{ $pct }}%)</span>
                                            </div>
                                        </div>
                                        <div class="status-progress">
                                            <div class="status-progress-fill {{ $statusKey }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="ri ri-pie-chart-line"></i></div>
                                <p class="empty-state-text">No order summary data available yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════ --}}
        {{-- ══  LOW STOCK LIST  +  RECENT ORDERS                ══ --}}
        {{-- ═══════════════════════════════════════════════════════ --}}
        <div class="row g-4">
            {{-- ── Low Stock List ── --}}
            <div class="col-xl-6">
                <div class="card dash-section h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="section-title mb-0"><i class="ri ri-alarm-warning-line me-2 text-warning"></i>Low Stock Alert</h5>
                            <p class="section-subtitle mt-1">Amazon stock below threshold of <strong style="color:#d97706">{{ $lowStockLimit }}</strong></p>
                        </div>
                        <a href="{{ route('items.low-stock-alerts') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="ri ri-arrow-right-up-line me-1"></i>View All
                        </a>
                    </div>
                    <div class="table-responsive low-stock-scroll">
                        <table class="table low-stock-table mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Amazon Stock</th>
                                    <th>Available</th>
                                    <th style="width:70px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockItems as $item)
                                    @php
                                        $amzStock = (int) $item->amazon_stock;
                                        $urgency = match(true) {
                                            $amzStock == 0 => 'critical',
                                            $amzStock <= ($lowStockLimit / 2) => 'low',
                                            default => 'medium',
                                        };
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="position-relative">
                                                    <img src="{{ $item->mainImage ?: asset('image_bucket/Setting/company_logo.png') }}"
                                                        alt="Item" class="item-thumb">
                                                    <span class="urgency-dot {{ $urgency }} position-absolute" style="bottom:-1px;right:-1px"></span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark" style="font-size:.86rem">
                                                        {{ \Illuminate\Support\Str::limit($item->name ?: 'Unknown Item', 18, '...') }}
                                                    </div>
                                                    <small class="text-muted" style="font-size:.72rem">{{ $item->asin ?: '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <code style="font-size:.76rem;background:#f1f5f9;padding:2px 8px;border-radius:6px;color:#475569">
                                                {{ $item->sku }}
                                            </code>
                                        </td>
                                        <td>
                                            <span class="stock-badge {{ $urgency }}">
                                                @if($amzStock == 0)
                                                    <i class="ri ri-error-warning-line"></i>
                                                @endif
                                                {{ $amzStock }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-medium" style="font-size:.88rem">{{ (int) $item->available_stock }}</span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('items.show', encrypt($item->id)) }}"
                                                class="btn-stock-view text-decoration-none">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <div class="empty-state-icon" style="background:#dcfce7"><i class="ri ri-checkbox-circle-line text-success"></i></div>
                                                <p class="empty-state-text">All items are above the stock threshold. 🎉</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ── Recent Orders ── --}}
            <div class="col-xl-6">
                <div class="card dash-section h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="section-title mb-0"><i class="ri ri-shopping-bag-3-line me-2 text-primary"></i>Recent Orders</h5>
                            <p class="section-subtitle mt-1">Latest orders synced into the system</p>
                        </div>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="ri ri-arrow-right-up-line me-1"></i>View All
                        </a>
                    </div>
                    <div class="card-body p-0" style="max-height:420px;overflow-y:auto">
                        @forelse ($recentOrders as $order)
                            @php
                                $statusClass = match ($order->OrderStatus) {
                                    'Shipped' => 'shipped',
                                    'Pending' => 'pending',
                                    'Canceled' => 'canceled',
                                    'Unshipped' => 'unshipped',
                                    default => 'other',
                                };
                            @endphp
                            <div class="recent-order-item">
                                {{-- Date Chip --}}
                                <div class="order-date-chip">
                                    @if ($order->PurchaseDate)
                                        <span class="day">{{ date('d', strtotime($order->PurchaseDate)) }}</span>
                                        <span class="month">{{ date('M', strtotime($order->PurchaseDate)) }}</span>
                                    @else
                                        <span class="day">--</span>
                                        <span class="month">N/A</span>
                                    @endif
                                </div>
                                {{-- Order Info --}}
                                <div class="flex-grow-1">
                                    <div class="order-id-text">{{ $order->AmazonOrderId }}</div>
                                    <div class="order-time-text">
                                        {{ $order->PurchaseDate ? date('h:i A', strtotime($order->PurchaseDate)) : '-' }}
                                    </div>
                                </div>
                                {{-- Status --}}
                                <div>
                                    <span class="order-status-chip {{ $statusClass }}">{{ $order->OrderStatus ?: 'Unknown' }}</span>
                                </div>
                                {{-- Amount --}}
                                <div class="order-amount">
                                    @if ($order->OrderTotal_Amount)
                                        {{ $order->OrderTotal_CurrencyCode ?: '£' }} {{ number_format($order->OrderTotal_Amount, 2) }}
                                    @else
                                        <span class="text-muted" style="font-weight:400;font-size:.82rem">—</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="ri ri-shopping-bag-line"></i></div>
                                <p class="empty-state-text">No recent orders available.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
