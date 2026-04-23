@extends('layouts.master')
@section('title', 'Settings')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <h4 class="card-header">Settings</h4>
            <form class="card-body" id="setting-form" action="{{ route('setting.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <hr class="my-4 mx-n4" />
                <div class="row g-4">
                    <h5 class="mb-0">Inventory Alerts</h5>
                    <div class="col-md-6">
                        <label for="low_stock_alert_limit">Low Stock Alert Limit</label>
                        <input type="number" min="0" id="low_stock_alert_limit" name="low_stock_alert_limit"
                            class="form-control" placeholder="Enter low stock alert limit"
                            value="{{ isset($setting['low_stock_alert_limit']) ? $setting['low_stock_alert_limit']['option_value'] : 0 }}">
                        <small class="text-muted">Items with Amazon stock below this value will appear in Low Stock Alerts.</small>
                    </div>

                    <hr class="my-4 mx-n4" />
                    <h5 class="mb-0">Amazon Credentials</h5>
                    <div class="col-md-6">
                        <label for="client_id">Client ID</label>
                        <input type="text" id="client_id" name="client_id" class="form-control" placeholder="Enter Client ID"
                            value="{{ isset($setting['client_id']) ? $setting['client_id']['option_value'] : '' }}">

                        @error('client_id')
                            <span id="client_id_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="client_id_error"></span>
                    </div>

                    <div class="col-md-6">
                        <label for="client_secret">Client Secret</label>
                        <input type="text" id="client_secret" name="client_secret" class="form-control"
                            placeholder="Enter Client Secret"
                            value="{{ isset($setting['client_secret']) ? $setting['client_secret']['option_value'] : '' }}">

                        @error('client_secret')
                            <span id="client_secret_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="client_secret_error"></span>
                    </div>

                    <div class="col-md-6">
                        <label for="Refresh Token">Refresh Token</label>
                        <input type="text" id="refresh_token" name="refresh_token" class="form-control"
                            placeholder="Enter Refresh Token"
                            value="{{ isset($setting['refresh_token']) ? $setting['refresh_token']['option_value'] : '' }}">

                        @error('refresh_token')
                            <span id="refresh_token_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="refresh_token_error"></span>
                    </div>

                    <div class="col-md-6">
                        <label for="seller_id">Seller ID</label>
                        <input type="text" id="seller_id" name="seller_id" class="form-control"
                            placeholder="Enter Seller ID"
                            value="{{ isset($setting['seller_id']) ? $setting['seller_id']['option_value'] : '' }}">

                        @error('seller_id')
                            <span id="seller_id_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="seller_id_error"></span>
                    </div>
                    <hr class="my-4 mx-n4" />
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-head" style="padding: 15px; box-shadow: 0px 2px 2px #d3d3d35c">
                                <h5 class="mb-0">Company Logo</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="form-floating form-floating-outline">
                                        <input type="file" id="company_logo" name="company_logo"
                                            class="form-control" placeholder="Enter Company Logo" />
                                    </div>
                                    @error('company_logo')
                                        <span id="company_logo_error" class="error">{{ $message }}</span>
                                    @enderror
                                    <span id="company_logo_error"></span>
                                </div>
                                <div class="text-center mt-4">
                                    <img src="{{ asset('image_bucket/Setting/company_logo.png') }}" alt="Company Logo"
                                        style="width: 100%; max-width: 320px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-head" style="padding: 15px; box-shadow: 0px 2px 2px #d3d3d35c">
                                <h5 class="mb-0">Company Logo Light</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="form-floating form-floating-outline">
                                        <input type="file" id="company_logo_light" name="company_logo_light"
                                            class="form-control" placeholder="Enter Company Logo" />
                                    </div>
                                    @error('company_logo_light')
                                        <span id="company_logo_light_error" class="error">{{ $message }}</span>
                                    @enderror
                                    <span id="company_logo_light_error"></span>
                                </div>
                                <div class="text-center mt-4">
                                    <img src="{{ asset('image_bucket/Setting/company_logo_light.png') }}" alt="Company Logo"
                                        style="width: 100%; max-width: 320px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-head" style="padding: 15px; box-shadow: 0px 2px 2px #d3d3d35c">
                                <h5 class="mb-0">Website Favicon</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="form-floating form-floating-outline">
                                        <input type="file" id="company_favicon" name="company_favicon"
                                            class="form-control" placeholder="Enter Company Logo" />
                                    </div>
                                    @error('company_favicon')
                                        <span id="company_favicon_error" class="error">{{ $message }}</span>
                                    @enderror
                                    <span id="company_favicon_error"></span>
                                </div>
                                <div class="text-center mt-4">
                                    <img src="{{ asset('image_bucket/Setting/company_favicon_logo.png') }}"
                                        alt="Website Favicon" style="width: 100%; max-width: 320px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 proceed-btn">Save</button>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
@endpush
