@extends('layouts.master')
@section('title', 'Amazon Stock Movements')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
@endpush
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Amazon Stock Movements</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="filterItem" class="form-label">Item</label>
                        <select class="form-select select2" id="filterItem">
                            <option value="">-- Select Item --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->sku }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="filterDirection" class="form-label">Movement</label>
                        <select class="form-select" id="filterDirection">
                            <option value="">-- All --</option>
                            <option value="in">Stock In</option>
                            <option value="out">Stock Out</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="filterStartDate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="filterStartDate" />
                    </div>

                    <div class="col-md-2">
                        <label for="filterEndDate" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="filterEndDate" />
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button class="btn btn-primary w-100" id="applyFilters">
                                <i class="ri ri-filter-line me-2"></i>Apply Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive card-datatable mt-2">
                <table class="table amazon_stock_movements_table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>SKU</th>
                            <th>ASIN</th>
                            <th>Movement</th>
                            <th>Quantity</th>
                            <th>Stock Before/After</th>
                            <th>Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(function() {
            var table = $('.amazon_stock_movements_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('getAmazonStockMovements') }}",
                    data: function(d) {
                        d.item_id = $('#filterItem').val();
                        d.movement_direction = $('#filterDirection').val();
                        d.start_date = $('#filterStartDate').val();
                        d.end_date = $('#filterEndDate').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'item_name',
                        name: 'item.name'
                    },
                    {
                        data: 'item_sku',
                        name: 'sku'
                    },
                    {
                        data: 'asin',
                        name: 'asin'
                    },
                    {
                        data: 'movement_direction_badge',
                        name: 'movement_direction'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'stock_info',
                        name: 'stock_info',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'notes',
                        name: 'notes'
                    },
                ],
                layout: {
                    topStart: {
                        rowClass: 'row mx-2 justify-content-between',
                        features: [{
                            pageLength: {
                                menu: [10, 25, 50, 100],
                                text: 'Show_MENU_entries'
                            }
                        }]
                    },
                    topEnd: {
                        search: {
                            placeholder: 'Type search here'
                        }
                    }
                },
            });

            $('#applyFilters').on('click', function() {
                table.draw();
            });

            $('.select2').select2();
        });
    </script>
@endpush
