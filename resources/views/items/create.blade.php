@extends('layouts.master')
@section('title', isset($item) ? 'Edit Item' : 'Add Item')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <h4 class="card-header">{{ isset($item) ? 'Edit Item' : 'Add Item' }}</h5>
            <form class="card-body" id="items-form" action="{{ isset($item) ? route('items.update', encrypt($item->id)) : route('items.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <hr class="mb-4 mx-n4 m-0" />
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name">Name<span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name', $item->name ?? '') }}"/>
                        @error('name')
                            <span id="name_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="name_error"></span>
                    </div>

                    <div class="col-md-6">
                        <label for="sku">Sku<span class="text-danger">*</span></label>
                        <input type="text" id="sku" name="sku" class="form-control" placeholder="Enter Sku" value="{{ old('sku', $item->sku ?? '') }}"/>
                        @error('sku')
                            <span id="sku_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="sku_error"></span>
                    </div>

                    <div class="col-md-6">
                        <label for="status">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="1" {{ isset($item) ? ($item->status == 1 ? "selected" : "") : "" }}>Active</option>
                            <option value="0" {{ isset($item) ? ($item->status == 0 ? "selected" : "") : "" }}>InActive</option>
                        </select>
                        @error('status')
                            <span id="status_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="status_error"></span>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 proceed-btn">Save</button>
                    <a href="{{ route('items.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $("#items-form").validate({
                rules: {
                    name: {
                        required: true,
                    },
                    status: {
                        required: true,
                    }

                },
                messages: {
                    name: {
                        required: "Please enter name.",
                    },
                    status: {
                        required: "Please enter status.",
                    }
                },
                errorPlacement: function(error, element) {
                    error.insertAfter($("#" + element.attr("name") + "_error"));
                },
                submitHandler: function(form) {
                    $(".proceed-btn").hide();
                    return true;
                }
            });
        });
    </script>
@endpush
