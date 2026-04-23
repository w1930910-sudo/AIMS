@extends('layouts.master')
@section('title', 'Low Stock Alerts')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <style>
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

        .metric-icon.orange {
            background: #fff3e0;
            color: #ef6c00;
        }

        .metric-icon.red {
            background: #ffebee;
            color: #c62828;
        }

        .metric-icon.blue {
            background: #e3f2fd;
            color: #1565c0;
        }

        .metric-icon.green {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .dash-section {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(18, 52, 88, 0.07);
            overflow: hidden;
        }

        .dash-section .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            padding: 1.25rem 1.5rem;
        }

        .section-title {
            color: #2c3e50;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: .15rem;
        }

        .section-subtitle {
            color: #8094ae;
            font-size: .8rem;
            margin-bottom: 0;
        }

        .low-stock-toolbar-form .toolbar-controls {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: flex-end;
            align-items: center;
        }

        .low-stock-toolbar-form .toolbar-select {
            width: 90px;
            min-width: 90px;
        }

        .low-stock-toolbar-form .toolbar-search {
            flex: 1 1 260px;
            min-width: 220px;
        }

        .low-stock-toolbar-form .toolbar-btn {
            min-width: 120px;
        }

        .low-stock-pagination-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: space-between;
            align-items: center;
        }

        .low-stock-pagination-footer .pagination {
            margin-bottom: 0;
        }

        .catalog-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 24px rgba(18, 52, 88, 0.06);
            transition: all .2s ease;
        }

        .catalog-card:hover {
            box-shadow: 0 16px 32px rgba(18, 52, 88, 0.1);
            transform: translateY(-2px);
        }

        .catalog-thumb {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #e9ecef;
            flex-shrink: 0;
        }

        .catalog-item-name {
            display: block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .catalog-meta-label {
            color: #8094ae;
            display: block;
            font-size: .7rem;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .catalog-meta-value {
            color: #334155;
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
        }

        .catalog-item-name {
            display: block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .item-code {
            background: #f1f5f9;
            border-radius: 6px;
            color: #475569;
            display: inline-flex;
            font-family: 'Cascadia Code', 'Fira Code', monospace;
            font-size: .72rem;
            font-weight: 600;
            line-height: 1.25;
            max-width: 100%;
            padding: 3px 8px;
            white-space: nowrap;
        }

        .stock-chip {
            align-items: center;
            border-radius: 999px;
            display: inline-flex;
            font-size: .72rem;
            font-weight: 700;
            padding: 4px 10px;
            white-space: nowrap;
        }

        .stock-chip.danger {
            background: #fef2f2;
            color: #dc2626;
        }

        .stock-chip.warning {
            background: #fff7ed;
            color: #ea580c;
        }

        .btn-view-item {
            background: transparent;
            border: 1.5px solid #123458;
            border-radius: 8px;
            color: #123458;
            font-size: .78rem;
            font-weight: 600;
            padding: .35rem .8rem;
            transition: all .2s ease;
        }

        .btn-view-item:hover {
            background: #123458;
            color: #fff;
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

        @media (max-width: 767.98px) {
            .low-stock-toolbar-form .toolbar-controls>* {
                width: 100%;
            }

            .low-stock-toolbar-form .toolbar-select {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon orange"><i class="ri ri-alarm-warning-line"></i></div>
                            <span class="badge bg-label-warning">Configured</span>
                        </div>
                        <small class="text-muted d-block">Alert Threshold</small>
                        <h3 class="mb-1">{{ number_format($threshold) }}</h3>
                        <p class="mb-0 text-muted">Low stock trigger level from settings.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon red"><i class="ri ri-error-warning-line"></i></div>
                            <span class="badge bg-label-danger">Alerted</span>
                        </div>
                        <small class="text-muted d-block">Low Stock Items</small>
                        <h3 class="mb-1">{{ number_format($stats['low_stock_items']) }}</h3>
                        <p class="mb-0 text-muted">Items currently below configured threshold.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon blue"><i class="ri ri-flashlight-line"></i></div>
                            <span class="badge bg-label-primary">Critical</span>
                        </div>
                        <small class="text-muted d-block">Critical Items</small>
                        <h3 class="mb-1">{{ number_format($stats['critical_items']) }}</h3>
                        <p class="mb-0 text-muted">Items in the most urgent low stock range.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card metric-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="metric-icon green"><i class="ri ri-amazon-line"></i></div>
                            <span class="badge bg-label-success">Total</span>
                        </div>
                        <small class="text-muted d-block">Amazon Stock (Alerted)</small>
                        <h3 class="mb-1">{{ number_format((int) $stats['total_amazon_stock']) }}</h3>
                        <p class="mb-0 text-muted">Combined Amazon stock of alerted items.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card dash-section mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="section-title mb-0"><i class="ri ri-alarm-warning-line me-2 text-warning"></i>Low Stock
                        Listing</h5>
                    <p class="section-subtitle mt-1">Items with Amazon stock below {{ $threshold }} are shown here.</p>
                </div>
                <form method="GET" action="{{ route('items.low-stock-alerts') }}" class="low-stock-toolbar-form w-100"
                    style="max-width: 880px;">
                    <div class="toolbar-controls">
                        <select name="per_page" class="form-select toolbar-select">
                            @foreach ([12, 24, 48, 96] as $size)
                                <option value="{{ $size }}" {{ (int) $perPage === $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="q" value="{{ $search }}"
                            class="form-control toolbar-search" placeholder="Search by name, SKU or ASIN">
                        <button type="submit" class="btn btn-primary toolbar-btn">Search</button>
                        <button type="button"
                            class="btn btn-outline-secondary toolbar-btn low-stock-clear-btn {{ $search === '' ? 'd-none' : '' }}">
                            Clear
                        </button>
                        <a href="{{ route('setting.index') }}" class="btn btn-outline-primary toolbar-btn">Update Alert
                            Limit</a>
                    </div>
                </form>
            </div>
        </div>

        <div id="low-stock-listing-wrapper">
            <div class="card dash-section">
                <div class="card-body text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted mt-3 mb-0">Loading low stock items...</p>
                </div>
            </div>
        </div>
        <div id="low-stock-pagination-wrapper" class="mt-4"></div>
        <table id="low-stock-yajra-table" class="d-none">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>SKU</th>
                    <th>ASIN</th>
                    <th>Amazon Stock</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(function() {
            const threshold = Number(@json((int) $threshold));
            const fallbackImage = @json(asset('assets/img/products/1.png'));
            const $form = $('.low-stock-toolbar-form');
            const $listingWrapper = $('#low-stock-listing-wrapper');
            const $paginationWrapper = $('#low-stock-pagination-wrapper');
            const $searchInput = $form.find('input[name="q"]');
            const $clearButton = $form.find('.low-stock-clear-btn');
            const $perPageSelect = $form.find('select[name="per_page"]');

            function toggleClearButton() {
                if ($.trim($searchInput.val()) === '') {
                    $clearButton.addClass('d-none');
                    return;
                }
                $clearButton.removeClass('d-none');
            }

            function escapeHtml(value) {
                return $('<div>').text(value ?? '').html();
            }

            function renderEmptyState(message) {
                $listingWrapper.html(
                    '<div class="card dash-section"><div class="card-body"><div class="empty-state"><div class="empty-state-icon"><i class="ri ri-search-line"></i></div><h6 class="mb-1">No low stock items found</h6><p class="empty-state-text">' +
                    message + '</p></div></div></div>'
                );
            }

            function buildPagination(pageInfo) {
                const totalRecords = Number(pageInfo.recordsDisplay || 0);
                const totalPages = Math.max(1, Number(pageInfo.pages || 0));
                const currentPage = Math.min(Math.max(0, Number(pageInfo.page || 0)), totalPages - 1);
                const startEntry = totalRecords === 0 ? 0 : Number(pageInfo.start || 0) + 1;
                const endEntry = totalRecords === 0 ? 0 : Number(pageInfo.end || 0);

                let start = Math.max(0, currentPage - 1);
                let end = Math.min(totalPages - 1, currentPage + 1);

                if (currentPage <= 1) {
                    end = Math.min(totalPages - 1, 2);
                }
                if (currentPage >= totalPages - 2) {
                    start = Math.max(0, totalPages - 3);
                }

                let paginationHtml =
                    '<nav aria-label="Low stock pagination"><ul class="pagination justify-content-end">';
                paginationHtml += '<li class="page-item ' + (currentPage === 0 ? 'disabled' : '') +
                    '"><a class="page-link low-stock-page-link" href="#" data-page="0" aria-label="First">&laquo;</a></li>';
                paginationHtml += '<li class="page-item ' + (currentPage === 0 ? 'disabled' : '') +
                    '"><a class="page-link low-stock-page-link" href="#" data-page="' + (currentPage - 1) +
                    '" aria-label="Previous">&lsaquo;</a></li>';

                if (start > 0) {
                    paginationHtml +=
                        '<li class="page-item"><a class="page-link low-stock-page-link" href="#" data-page="0">1</a></li>';
                    if (start > 1) {
                        paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }

                for (let page = start; page <= end; page++) {
                    const isActive = page === currentPage ? ' active' : '';
                    paginationHtml += '<li class="page-item' + isActive +
                        '"><a class="page-link low-stock-page-link" href="#" data-page="' +
                        page + '">' + (page + 1) + '</a></li>';
                }

                if (end < totalPages - 1) {
                    if (end < totalPages - 2) {
                        paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    paginationHtml +=
                        '<li class="page-item"><a class="page-link low-stock-page-link" href="#" data-page="' +
                        (totalPages - 1) + '">' + totalPages + '</a></li>';
                }

                paginationHtml += '<li class="page-item ' + (currentPage === totalPages - 1 ? 'disabled' : '') +
                    '"><a class="page-link low-stock-page-link" href="#" data-page="' + (currentPage + 1) +
                    '" aria-label="Next">&rsaquo;</a></li>';
                paginationHtml += '<li class="page-item ' + (currentPage === totalPages - 1 ? 'disabled' : '') +
                    '"><a class="page-link low-stock-page-link" href="#" data-page="' + (totalPages - 1) +
                    '" aria-label="Last">&raquo;</a></li>';
                paginationHtml += '</ul></nav>';

                const infoHtml = '<div class="low-stock-pagination-info">Showing ' + startEntry + ' to ' +
                    endEntry + ' of ' + totalRecords + ' entries</div>';
                $paginationWrapper.html('<div class="low-stock-pagination-footer">' + infoHtml + paginationHtml +
                    '</div>');
            }

            function renderCards(rows) {
                if (!rows.length) {
                    const emptyMessage = threshold > 0 ?
                        'All items are currently above the configured alert threshold.' :
                        'Set a low stock alert threshold greater than 0 from settings to start alerts.';
                    renderEmptyState(emptyMessage);
                    return;
                }

                let html = '<div class="row g-4">';
                rows.forEach(function(item) {
                    const statusActive = Number(item.item_status) === 1;
                    const isCritical = Boolean(item.is_critical);
                    const amazonStock = Number(item.amazon_stock ?? 0);
                    const availableStock = Number(item.available_stock ?? 0);
                    const totalStock = Number(item.total_stock ?? 0);
                    const shortBy = Number(item.short_by ?? 0);
                    const avgPrice = Number(item.average_purchase_price ?? 0).toFixed(2);
                    const imageUrl = item.image_url ? escapeHtml(item.image_url) : fallbackImage;
                    const detailUrl = item.detail_url ? escapeHtml(item.detail_url) : '#';
                    const name = escapeHtml(item.name || 'N/A');
                    const sku = escapeHtml(item.sku || '-');
                    const asin = escapeHtml(item.asin || '-');

                    html +=
                        '<div class="col-md-6 col-xl-4"><div class="card h-100 border"><div class="card-body d-flex flex-column">';
                    html += '<div class="d-flex align-items-start justify-content-between mb-3">';
                    html += '<img src="' + imageUrl + '" alt="' + name +
                        '" class="rounded-3" width="48" height="48" style="object-fit:cover;" onerror="this.src=\'' +
                        fallbackImage + '\'">';
                    html += '<div class="d-flex align-items-center gap-2">';
                    html += '<span class="badge rounded-pill bg-label-' + (isCritical ? 'danger' :
                            'warning') + '">' + (isCritical ? 'Critical' : 'Low Stock') +
                        '</span>';
                    html += '<span class="badge rounded-pill bg-label-' + (statusActive ? 'success' :
                            'danger') + '">' + (statusActive ? 'Active' : 'Inactive') +
                        '</span>';
                    html += '</div></div>';

                    html += '<div class="mb-3"><h6 class="mb-1 catalog-item-name" title="' + name + '">' +
                        name + '</h6><p class="mb-0 text-muted">SKU: ' + sku + '</p></div>';
                    html += '<div class="row g-3 mb-4">';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">ASIN</small><h6 class="mb-0 fw-semibold">' +
                        asin + '</h6></div>';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">Avg. Price</small><h6 class="mb-0 fw-semibold">' +
                        avgPrice +
                        '</h6></div>';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">Amazon Stock</small><h6 class="mb-0 fw-semibold text-' +
                        (isCritical ? 'danger' : 'warning') + '">' + amazonStock + '</h6></div>';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">Short By</small><h6 class="mb-0 fw-semibold">' +
                        shortBy +
                        '</h6></div>';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">Available Stock</small><h6 class="mb-0 fw-semibold">' +
                        availableStock + '</h6></div>';
                    html +=
                        '<div class="col-6"><small class="text-muted d-block text-uppercase">Total Stock</small><h6 class="mb-0 fw-semibold">' +
                        totalStock + '</h6></div>';
                    html += '</div>';

                    html += '<div class="mt-auto d-flex justify-content-between align-items-center">';
                    html += '<small class="text-muted">Threshold: ' + threshold + '</small>';
                    html += '<a href="' + detailUrl +
                        '" class="btn btn-primary btn-sm waves-effect waves-light"><i class="icon-base ri ri-eye-line icon-15px me-1"></i> View Details</a>';
                    html += '</div></div></div></div>';
                });
                html += '</div>';
                $listingWrapper.html(html);
            }

            const table = $('#low-stock-yajra-table').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                lengthChange: false,
                info: false,
                pageLength: Number($perPageSelect.val()) || 12,
                ajax: "{{ route('getLowStockItems') }}",
                order: [
                    [3, 'asc']
                ],
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'sku',
                        name: 'sku'
                    },
                    {
                        data: 'asin',
                        name: 'asin'
                    },
                    {
                        data: 'amazon_stock',
                        name: 'amazon_stock'
                    }
                ],
                dom: 't',
                drawCallback: function() {
                    const rows = table.rows({
                        page: 'current'
                    }).data().toArray();
                    renderCards(rows);

                    const pageInfo = table.page.info();
                    buildPagination(pageInfo);
                }
            });

            $form.on('change', 'select[name="per_page"]', function() {
                const pageSize = Number($(this).val()) || 12;
                table.page.len(pageSize).draw();
            });

            $searchInput.on('input', function() {
                toggleClearButton();
            });

            $form.on('submit', function(event) {
                event.preventDefault();
                table.search($.trim($searchInput.val())).draw();
            });

            $clearButton.on('click', function() {
                $searchInput.val('');
                toggleClearButton();
                table.search('').draw();
            });

            $(document).on('click', '.low-stock-page-link', function(event) {
                event.preventDefault();
                const $link = $(this);
                if ($link.parent().hasClass('disabled') || $link.parent().hasClass('active')) {
                    return;
                }

                const page = Number($link.data('page'));
                if (Number.isNaN(page)) {
                    return;
                }
                const pageInfo = table.page.info();
                const maxPage = Math.max(0, Number(pageInfo.pages || 1) - 1);
                const targetPage = Math.min(maxPage, Math.max(0, page));
                table.page(targetPage).draw('page');
            });

            if ($searchInput.val().trim() !== '') {
                table.search($.trim($searchInput.val())).draw();
            }
        });
    </script>
@endpush
