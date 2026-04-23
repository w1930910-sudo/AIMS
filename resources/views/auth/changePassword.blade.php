@extends('layouts.master')
@section('title', 'Change Password')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card mb-4">
            <h5 class="card-header">Change Password</h5>
            <form class="card-body" id="change-password-form" action="{{ route('password.update') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <hr class="my-4 mx-n4" />
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-password-toggle form-control-validation">
                            <label for="Current Password">Current Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="current_password" class="form-control" name="current_password"
                                        placeholder="Enter Old Password"
                                        aria-describedby="password" />
                                <span class="input-group-text cursor-pointer">
                                    <i class="icon-base ri ri-eye-off-line icon-20px"></i>
                                </span>
                            </div>
                        </div>
                        @error('current_password')
                            <span id="current_password_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="current_password_error"></span>
                    </div>

                    <div class="col-md-6">
                        <div class="form-password-toggle form-control-validation">
                            <label for="New Password">New Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password"
                                        placeholder="Enter New Password"
                                        aria-describedby="password" />
                                <span class="input-group-text cursor-pointer">
                                    <i class="icon-base ri ri-eye-off-line icon-20px"></i>
                                </span>
                            </div>
                        </div>
                        @error('password')
                            <span id="password_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="password_error"></span>
                    </div>

                    <div class="col-md-6">
                        <div class="form-password-toggle form-control-validation">
                            <label for="Confirm Password">Confirm Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="confirm_password" class="form-control" name="confirm_password"
                                        placeholder="Enter Confirm Password"
                                        aria-describedby="password" />
                                <span class="input-group-text cursor-pointer">
                                    <i class="icon-base ri ri-eye-off-line icon-20px"></i>
                                </span>
                            </div>
                        </div>
                        @error('confirm_password')
                            <span id="confirm_password_error" class="error">{{ $message }}</span>
                        @enderror
                        <span id="confirm_password_error"></span>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 proceed-btn">Save</button>
                    <button type="reset" class="btn btn-label-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    @push('script')
        <script>
            $(document).ready(function() {

                $.validator.addMethod("pwdcheck", function(value, element) {
                    return this.optional(element) ||
                        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/i.test(value);
                }, 'Password must contain one capital letter,one numerical and one special character');

                jQuery.validator.addMethod("notEqualTo", function(value, element, param) {
                    return this.optional(element) || value != param;
                }, "The new password must be different from the old password.");

                $("#change-password-form").validate({
                    rules: {
                        current_password: {
                            required: true,
                            pwdcheck: true,
                            minlength: 8
                        },
                        password: {
                            required: true,
                            pwdcheck: true,
                            minlength: 8,
                            notEqualTo: function() {
                                return $('#current_password').val()
                            },
                        },
                        confirm_password: {
                            required: true,
                            equalTo: "#password"
                        }

                    },
                    messages: {
                        current_password: {
                            required: "Please provide your Current password.",
                        },
                        password: {
                            required: "Please enter a new password.",
                            notEqualTo: "New password cannot be the same as the old password."
                        },
                        confirm_password: {
                            required: "Please confirm your new password.",
                            equalTo: "New password and confirmation do not match."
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
@endsection
