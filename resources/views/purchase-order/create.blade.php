@extends('layouts.master')
@section('title', 'Add Purchase Order')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <h4 class="card-header">Add Purchase Order</h4>
            <form class="card-body" id="purchase-order-form" action="{{ route('purchase-order.store') }}" method="POST">
                @csrf
                <hr class="mb-4 mx-n4 m-0" />
                <div class="row g-4">
                    <div class="col-md-4">
                        <label for="vendor">Vendor <span class="text-danger">*</span></label>
                        <select name="vendor" id="vendor" class="form-control select2">
                            <option value="">Select Vendor</option>
                            @foreach ($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                        @error('vendor')
                            <span id="vendor_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="vendor_error"></span>
                    </div>

                    <div class="col-md-4">
                        <label>PO Number <span class="text-danger">*</span></label>
                        <input type="text" name="po_number" class="form-control"
                            value="{{ old('po_number', $vendor->po_number ?? '') }}">
                        <span id="po_number_error" class="error"></span>
                    </div>
                    <div class="col-md-4">
                        <label>Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control"
                            value="{{ old('date', $vendor->date ?? '') }}">
                        <span id="date_error" class="error"></span>
                    </div>
                </div>
                <hr class="my-4 mx-n4" />
                <div class="ItemData d-none">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items-table">
                            <thead class="thead-light">
                                <tr>
                                    <th style="min-width: 180px;">Item <span class="text-danger">*</span></th>
                                    <th style="min-width: 150px;">Quantity <span class="text-danger">*</span></th>
                                    <th style="min-width: 150px;">Rate <span class="text-danger">*</span></th>
                                    <th style="min-width: 150px;">Amount <span class="text-danger">*</span></th>

                                    <th style="min-width: 100px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row">
                                    <td>
                                        <select name="item[]" class="form-control select2 item-select w-100">
                                            <option value="">Select Item</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}">{{ $item->sku }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="quantity[]"
                                            class="form-control quantity number mb-1 w-100" placeholder="Quantity" />
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">£</span>
                                            <input type="text" name="rate[]" class="form-control rate number w-100"
                                                placeholder="Rate" />
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">£</span>
                                            <input type="text" name="amount[]" class="form-control amount number w-100"
                                                readonly placeholder="Amount" />
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-primary mt-2" id="add-row">+ Add Item</button>
                        <span id="qty_rate_error" class="text-danger d-block mt-2"></span>
                    </div>

                    <hr class="my-4 mx-n4" />

                    <div class="row g-4">
                        <div class="col-md-3 mt-3">
                            <label for="sub_total">Sub Total</label>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="text" id="sub_total" name="sub_total" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <label for="tax_percentage">Tax (%)</label>
                            <input type="number" id="tax_percentage" name="tax_percentage" class="form-control"
                                placeholder="Enter tax %" min="0" max="100" step="0.01" value="0" />
                        </div>
                        <div class="col-md-3 mt-3">
                            <label for="tax_amount">Tax Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="text" id="tax_amount" name="tax_amount" class="form-control" readonly />
                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <label for="net_amount">Net Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="text" id="net_amount" name="net_amount" class="form-control" readonly />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="btn btn-primary proceed-btn">Save</button>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let vendorItems = [];

        // Function to calculate amount
        function calculateAmount(row) {
            let quantity = parseFloat(row.find('.quantity').val()) || 0;
            let rate = parseFloat(row.find('.rate').val()) || 0;
            let amount = quantity * rate;
            row.find('.amount').val(amount.toFixed(2));
            calculateTotal();
        }

        // Function to calculate total
        function calculateTotal() {
            let subTotal = 0;
            $('.amount').each(function() {
                subTotal += parseFloat($(this).val()) || 0;
            });
            $('#sub_total').val(subTotal.toFixed(2));

            // Calculate tax
            let taxPercentage = parseFloat($('#tax_percentage').val()) || 0;
            let taxAmount = (subTotal * taxPercentage) / 100;
            $('#tax_amount').val(taxAmount.toFixed(2));

            // Calculate net amount (subtotal + tax)
            let netAmount = subTotal + taxAmount;
            $('#net_amount').val(netAmount.toFixed(2));
        }

        $(document).on('input', '.quantity, .rate', function() {
            let row = $(this).closest('.item-row');
            calculateAmount(row);
        });

        // Add event listener for tax percentage changes
        $(document).on('input', '#tax_percentage', function() {
            calculateTotal();
        });

        $(document).ready(function() {
            $('.select2').select2();
            $(document).on('change', '#vendor', function() {
                let vendorId = $(this).val();
                if (vendorId) {
                    $.ajax({
                        url: "{{ route('purchase-order.get-vendor-items') }}",
                        type: "GET",
                        data: {
                            vendor_id: vendorId
                        },
                        success: function(response) {
                            vendorItems = response;
                            populateItems();
                            $('.ItemData').removeClass('d-none');
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            vendorItems = [];
                            populateItems(); // Clear items if error
                            $('.ItemData').addClass(
                                'd-none'); // Hide if error? or keep visible but empty
                        }
                    });
                } else {
                    $('.ItemData').addClass('d-none');
                    vendorItems = [];
                }
            });
        });

        function populateItems() {
            // Clear existing rows except the first one to reset state
            $('#items-table tbody tr.item-row:not(:first)').remove();

            // Reset the first row
            let firstRow = $('#items-table tbody tr.item-row:first');
            firstRow.find('.quantity').val('');
            firstRow.find('.rate').val('');
            firstRow.find('.amount').val('');

            // Update the select options
            let options = '<option value="">Select Item</option>';
            vendorItems.forEach(item => {
                // Check if item has sku or name, fallback to id if needed
                // Using sku as per HTML template, name as per JS template - let's use both if available or just one
                let label = item.sku ? item.sku : (item.name ? item.name : item.id);
                options += `<option value="${item.id}">${label}</option>`;
            });

            firstRow.find('.item-select').html(options);
            // Re-initialize select2 - content changed so we need to refresh or re-init
            // It's often safer to destroy and re-init if the structure changed significantly
            try {
                if (firstRow.find('.item-select').data('select2')) {
                    firstRow.find('.item-select').select2('destroy');
                }
            } catch (e) {}
            firstRow.find('.item-select').select2();
        }

        // Add new row
        $('#add-row').click(function() {
            let options = '<option value="">Select Item</option>';
            vendorItems.forEach(item => {
                let label = item.sku ? item.sku : (item.name ? item.name : item.id);
                options += `<option value="${item.id}">${label}</option>`;
            });

            let newRow = `<tr class="item-row">
                        <td>
                            <select name="item[]" class="form-control select2 item-select w-100">
                                ${options}
                            </select>
                        </td>
                        <td>
                            <input type="text" name="quantity[]" class="form-control quantity number mb-1 w-100"
                                placeholder="Quantity" />
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="text" name="rate[]" class="form-control rate number w-100"
                                    placeholder="Rate" />
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-text">£</span>
                                <input type="text" name="amount[]" class="form-control amount number w-100" readonly
                                    placeholder="Amount" />
                            </div>
                        </td>
                        <td><button type="button" class="btn btn-danger remove-row">Delete</button></td>
                    </tr>`;
            $('#items-table tbody').append(newRow);
            $('.select2').select2(); // Reinitialize Select2 for new rows
        });

        // Remove row
        $(document).on('click', '.remove-row', function() {
            $(this).closest('.item-row').remove();
            calculateTotal();
        });
    </script>
@endpush
