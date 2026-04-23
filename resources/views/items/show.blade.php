@extends('layouts.master')
@section('title', 'View Item')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Item Details</h5>
                <a href="{{ route('items.index') }}" class="btn btn-info btn-sm">Back</a>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-3 text-center">
                        @if (!empty($item->mainImage))
                            <img src="{{ $item->mainImage }}" alt="Item Image" class="img-fluid rounded border"
                                style="max-height: 220px;">
                        @else
                            <div class="border rounded p-4 text-muted">No Image</div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-semibold">Name</label>
                                <p class="mb-0">{{ $item->name ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">SKU</label>
                                <p class="mb-0">{{ $item->sku ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">ASIN</label>
                                <p class="mb-0">{{ $item->asin ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Marketplace</label>
                                <p class="mb-0">{{ $item->marketplaceId ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Product Type</label>
                                <p class="mb-0">{{ $item->productType ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Condition Type</label>
                                <p class="mb-0">{{ $item->conditionType ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Status</label>
                                <p class="mb-0">
                                    <span
                                        class="badge rounded-pill bg-label-{{ $item->status == 1 ? 'success' : 'danger' }}">
                                        {{ $item->status == 1 ? 'Active' : 'InActive' }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold">Average Purchase Price</label>
                                <p class="mb-0">£{{ number_format((float) ($item->purchaseOrderItems->avg('purchase_price') ?? 0), 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="fw-semibold">Total Stock</label>
                        <p class="mb-0">{{ (int) ($item->total_stock ?? 0) }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="fw-semibold">Sold Stock</label>
                        <p class="mb-0">{{ (int) ($item->sell_stock ?? 0) }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="fw-semibold">Available Stock</label>
                        <p class="mb-0">{{ (int) ($item->available_stock ?? 0) }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="fw-semibold">Amazon Stock</label>
                        <p class="mb-0">{{ (int) ($item->amazon_stock ?? 0) }}</p>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="mb-3">Assigned Vendors</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Vendor Name</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($item->vendorItems as $index => $vendorItem)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $vendorItem->vendor->name ?? '-' }}</td>
                                    <td>{{ $vendorItem->created_at ? $vendorItem->created_at->format('d/m/Y h:i A') : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No vendors assigned.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
