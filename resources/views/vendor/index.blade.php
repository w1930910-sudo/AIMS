@extends('layouts.master')
@section('title', 'Vendor')
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
@endpush
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Vendor</h5>
                <div class="dt-action-buttons text-end">
                    <a class="btn btn-secondary create-new btn-primary pt-2" style="margin-right:12px" tabindex="0"
                        aria-controls="DataTables_Table_0" href="{{ route('vendor.create') }}">
                        <span><i class="menu-icon icon-base ri ri-add-line m-0"></i><span class="d-none d-sm-inline-block">Add Vendor</span>
                        </span>
                    </a>
                </div>
            </div>
            <div class="table-responsive card-datatable  mt-2">
                <table class="table vendor_table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>status</th>
                            <th>Action</th>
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
        $(function () {
            var table = $('.vendor_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('getVendor') }}",
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
                ],
                createdRow: function (row, data, dataIndex) {
                    $('td:last-child', row).css({
                        'display': 'flex',
                    });
                },
                layout: {
                    topStart: {
                        rowClass: 'row mx-2 justify-content-between',
                        features: [
                            {
                                pageLength: {
                                    menu: [10, 25, 50, 100],
                                    text: 'Show_MENU_entries'
                                }
                            }
                        ]
                    },
                    topEnd: {
                        search: {
                            placeholder: 'Type search here'
                        }
                    }
                },
            });

        });
    </script>
@endpush
