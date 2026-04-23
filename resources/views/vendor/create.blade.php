@extends('layouts.master')
@section('title', isset($vendor) ? 'Edit Vendor' : 'Add Vendor')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <h4 class="card-header">{{ isset($vendor) ? 'Edit Vendor' : 'Add Vendor' }}</h4>

            <form class="card-body" id="vendor-form"
                action="{{ isset($vendor) ? route('vendor.update', encrypt($vendor->id)) : route('vendor.store') }}"
                method="POST">
                @csrf
                <hr class="mb-4 mx-n4 m-0" />
                <div class="row g-4">
                    <div class="col-md-6">
                        <label>Vendor ID</label>
                        <input type="text" name="vendor_id" class="form-control"
                            value="{{ old('vendor_id', $vendor->vendor_id ?? ($vendor_id ?? '')) }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $vendor->name ?? '') }}">
                        <span id="name_error" class="error"></span>
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $vendor->email ?? '') }}">
                        <span id="email_error" class="error"></span>
                    </div>
                    <div class="col-md-6">
                        <label>Mobile Number</label>
                        <input type="text" name="number" class="form-control number" maxlength="10"
                            value="{{ old('number', $vendor->number ?? '') }}">
                        <span id="number_error" class="error"></span>
                    </div>
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ isset($vendor) && $vendor->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ isset($vendor) && !$vendor->status ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                        <span id="status_error" class="error"></span>
                    </div>
                    <div class="col-md-12">
                        <label>Address</label>
                        <textarea name="address" class="form-control">{{ old('address', $vendor->address ?? '') }}</textarea>
                        <span id="address_error" class="error"></span>
                    </div>

                </div>
                <div class="pt-4">
                    <button type="submit" class="btn btn-primary proceed-btn">Save</button>
                    <a href="{{ route('vendor.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $("#vendor-form").validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        email: true
                    },
                    number: {
                        digits: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Vendor name is required."
                    },
                    status: {
                        required: "Please select status."
                    }
                },
                errorPlacement: function(error, element) {
                    error.insertAfter("#" + element.attr("name") + "_error");
                },
                submitHandler: function(form) {
                    $(".proceed-btn").hide();
                    return true;
                }
            });

        });
    </script>
@endpush
