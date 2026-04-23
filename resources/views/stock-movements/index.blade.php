@extends('layouts.master')
@section('title', 'Stock Movements')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
@endpush
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Stock Movements</h5>
            </div>

            <!-- Filters Section -->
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
                        <label for="filterStartDate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="filterStartDate" placeholder="mm/dd/yyyy" />
                    </div>

                    <div class="col-md-3">
                        <label for="filterEndDate" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="filterEndDate" placeholder="mm/dd/yyyy" />
                    </div>

                    <div class="col-md-3">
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
                <table class="table stock_movements_table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>Item SKU</th>
                            <th>Movement Type</th>
                            <th>Quantity</th>
                            <th>Stock Before/After</th>
                            <th>Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script>
        $(function() {
            // Initialize DataTable
            var table = $('.stock_movements_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('getStockMovements') }}",
                    data: function(d) {
                        d.item_id = $('#filterItem').val();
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
                        name: 'item.sku'
                    },
                    {
                        data: 'movement_type',
                        name: 'movement_type'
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
                createdRow: function(row, data, dataIndex) {
                    // Optional styling for the last cell
                },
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

            // Apply filters button
            $('#applyFilters').on('click', function() {
                table.draw();
            });
            $('.select2').select2();
        });
    </script>
@endpush
