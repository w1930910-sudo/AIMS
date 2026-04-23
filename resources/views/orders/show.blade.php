@extends('layouts.master')
@section('title', 'Orders Show')

@push('css')
    <style>
        body {
            background-color: #f4f6f9;
        }

        .invoice-container {
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        .invoice-header {
            border-bottom: 1px dashed #ddd;
            margin-bottom: 30px;
            padding-bottom: 20px;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
        }

        .invoice-meta {
            font-size: 14px;
            color: #6c757d;
        }

        .section-title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #34495e;
            border-left: 4px solid #0d6efd;
            padding-left: 10px;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px 18px;
            height: 100%;
        }

        .info-box p {
            margin-bottom: 6px;
            font-size: 14px;
        }

        .badge-status {
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 20px;
            text-transform: capitalize;
        }

        .table td {
            font-size: 14px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .total-box {
            text-align: right;
            margin-top: 20px;
        }

        .total-box h4 {
            font-weight: 700;
            margin: 0;
        }

        .currency {
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="invoice-container">

            <!-- Invoice Header -->
            <div class="invoice-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="invoice-title">Order Invoice</div>
                    <div class="invoice-meta">Order ID: <strong>{{ $order->AmazonOrderId }}</strong></div>
                </div>
                <div>
                    <span class="badge bg-success badge-status">{{ $order->OrderStatus }}</span>
                    <a href="{{ route('orders.index') }}" class="btn btn-info btn-sm">Back</a>
                    <a href="{{ route('orders.print', encrypt($order->id)) }}" class="btn btn-secondary btn-sm px-3"
                        title="Print Invoice" target="_blank" rel="noopener noreferrer" aria-label="Print Invoice">
                        <i class="icon-base ri ri-printer-line icon-15px"></i>
                    </a>
                </div>
            </div>

            <!-- Order Details -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="section-title">Order Information</h5>
                    <p><strong>Payment Method:</strong> {{ $order->PaymentMethod }}</p>
                    <p><strong>Shipment Level:</strong> {{ $order->ShipmentServiceLevelCategory }}</p>
                    <p><strong>Purchase Date:</strong>
                        {{ !empty($order->PurchaseDate) && strtotime($order->PurchaseDate) ? date('d/m/Y h:i A', strtotime($order->PurchaseDate)) : '-' }}
                    </p>
                    <p><strong>Latest Ship Date:</strong>
                        {{ !empty($order->LatestShipDate) && strtotime($order->LatestShipDate) ? date('d/m/Y h:i A', strtotime($order->LatestShipDate)) : '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <h5 class="section-title">Shipping Address</h5>
                    <p><strong>City:</strong> {{ $order->ShippingAddress_City }}</p>
                    <p><strong>Postal Code:</strong> {{ $order->ShippingAddress_PostalCode }}</p>
                    <p><strong>Country:</strong> {{ $order->ShippingAddress_CountryCode }}</p>
                </div>
            </div>

            <!-- Item Details -->
            <h5 class="section-title">Item Details</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>ASIN</th>
                            <th>Seller SKU</th>
                            <th>Number Of Items</th>
                            <th>Qty Shipped</th>
                            <th>Item Price</th>
                            <th>Shipping Price</th>
                            <th>Shipping Discount</th>
                            <th>Promotion Discount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->Title }}</td>
                                <td>{{ $item->ASIN }}</td>
                                <td>{{ $item->SellerSKU }}</td>
                                <td>{{ $item->NumberOfItems }}</td>
                                <td>{{ $item->QuantityShipped }}</td>
                                <td>£{{ $item->ItemPrice_Amount }}</td>
                                <td>£{{ $item->ShippingPrice_Amount ?? 0 }}</td>
                                <td>
                                    £{{ $item->ShippingDiscount_Amount ?? 0 }}<br>
                                    <small class="text-muted">Tax:
                                        £{{ $item->ShippingDiscountTax_Amount ?? 0 }}</small>
                                </td>
                                <td>
                                    £{{ $item->PromotionDiscount_Amount ?? 0 }}<br>
                                    <small class="text-muted">Tax:
                                        £{{ $item->PromotionDiscountTax_Amount ?? 0 }}</small>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Number of Items:</strong> {{ $order->NumberOfItemsShipped }}</p>
                </div>
                <div class="col-md-6 total-box">
                    <h4>Total Amount: £{{ $order->OrderTotal_Amount }}</h4>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('script')
@endpush
