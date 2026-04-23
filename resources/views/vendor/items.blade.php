@extends('layouts.master')
@section('title', 'Manage Vendor Items')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endpush

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Vendor /</span> Manage Items for {{ $vendor->name }}
        </h4>

        <!-- Form -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Assign New Product</h5>
                <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Back to Vendors</a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('vendor.items.store', encrypt($vendor->id)) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <label for="item_id" class="form-label">Select Product</label>
                            <select name="item_id" id="item_id" class="form-select select2" required>
                                <option value="">Select a Product</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->sku }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Add Item</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="card">
            <h5 class="card-header">Assigned Items List</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>SKU</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendorItems as $vItem)
                            <tr>
                                <td><p style="word-wrap: anywhere; white-space: break-spaces;">{{ $vItem->item->name ?? 'N/A' }}</p></td>
                                <td>{{ $vItem->item->sku ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('vendor.items.destroy', encrypt($vItem->id)) }}"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to remove this item?')">
                                        <i class="icon-base ri ri-delete-bin-6-line icon-15px"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No items assigned to this vendor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                placeholder: "Select a Product",
                allowClear: true
            });
        });
    </script>
@endpush
