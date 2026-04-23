@extends('layouts.master')
@section('title', 'Purchase Order Invoice')
@push('css')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #invoice-section,
            #invoice-section * {
                visibility: visible;
            }

            #invoice-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
@endpush
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card shadow-sm">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center no-print">
                <h5 class="mb-0">Purchase Order Invoice</h5>
                <div>
                    <button class="btn btn-light btn-sm" onclick="printInvoice()">
                        <i class="bx bx-printer me-1"></i> Print
                    </button>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </div>

            <!-- Invoice Body -->
            <div class="card-body" id="invoice-section">
                <!-- Company / Invoice Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2">Vendor Details</h6>
                        <p class="mb-1"><strong>Name:</strong> {{ $purchase_inventory->vendor->name }}</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6 class="fw-bold mb-2">Invoice Details</h6>
                        <p class="mb-1"><strong>Challan No:</strong> {{ $purchase_inventory->po_number }}</p>
                        <p class="mb-1"><strong>Date:</strong>
                            {{ \Carbon\Carbon::parse($purchase_inventory->date)->format('d-m-Y') }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Quantity</th>
                                <th class="text-end">Rate</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchase_inventory->items as $sellItem)
                                <tr>
                                    <td>
                                        @foreach ($items as $item)
                                            {{ $sellItem->item_id == $item->id ? $item->name : '' }}
                                        @endforeach
                                    </td>
                                    <td class="text-end">{{ $sellItem->quantity }}</td>
                                    <td class="text-end">£{{ number_format($sellItem->purchase_price, 2) }}</td>
                                    <td class="text-end fw-semibold">
                                        £{{ number_format($sellItem->total_price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end mt-4">
                    <div class="col-md-4">
                        <table class="table table-borderless">
                            <tr>
                                <th class="text-end">Sub Total:</th>
                                <td class="text-end">
                                    @php
                                        $subTotal =
                                            $purchase_inventory->total_amount - ($purchase_inventory->tax_amount ?? 0);
                                    @endphp
                                    £{{ number_format($subTotal, 2) }}
                                </td>
                            </tr>
                            @if ($purchase_inventory->tax_percentage > 0)
                                <tr>
                                    <th class="text-end">Tax ({{ number_format($purchase_inventory->tax_percentage, 2) }}%):
                                    </th>
                                    <td class="text-end">£{{ number_format($purchase_inventory->tax_amount ?? 0, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="border-top">
                                <th class="text-end fs-6">Net Amount:</th>
                                <td class="text-end fs-6 fw-bold">
                                    £{{ number_format($purchase_inventory->total_amount, 2) }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Signature -->
                <div class="mt-5">
                    <p class="fw-bold mb-4">Authorized Signature</p>
                    <div style="width: 250px; border-bottom: 1px solid #000;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
@endpush
