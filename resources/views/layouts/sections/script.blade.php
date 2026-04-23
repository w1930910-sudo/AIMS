<!-- build:js assets/vendor/js/theme.js  -->

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>

<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/toastr/toastr.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('assets/js/main.js') }}"></script>
<!-- Page JS -->
<script>
    // Message in toast
    @if (session()->has('success'))
        showToast("success", "{{ session('model') }}", "{{ session('success') }}");
    @endif
    @if (session()->has('error'))
        showToast("error", "{{ session('model') }}", "{{ session('error') }}");
    @endif

    function showToast(status, title, msg) {
        isRtl = $('html').attr('dir') === 'rtl',
            prePositionClass =
            typeof toastr.options.positionClass === 'undefined' ? 'toast-top-right' : toastr.options.positionClass;

        toastr.options = {
            maxOpened: 2,
            autoDismiss: true,
            closeButton: true,
            debug: true,
            newestOnTop: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            preventDuplicates: true,
            onclick: null,
            rtl: isRtl
        };

        //Add fix for multiple toast open while changing the position
        if (prePositionClass != toastr.options.positionClass) {
            toastr.options.hideDuration = 0;
            toastr.clear();
        }

        var $toast = toastr[status](msg, title); // Wire up an event handler to a button in the toast, if it exists
    }

    $(document).on('keydown', '.number', function (e) {
        var key = e.charCode || e.keyCode || 0;
        var shift = e.shiftKey;
        var sanitizedValue = $(this).val().replace(/[^0-9.]/g, '');
        $(this).val(sanitizedValue);
        return (
            key == 8 ||
            key == 9 ||
            key == 13 ||
            key == 46 ||
            key == 110 ||
            key == 190 ||
            (key >= 35 && key <= 40) ||
            ((key >= 48 && key <= 57) && !shift) ||
            ((key >= 96 && key <= 105) && !shift));
        var key = event.keyCode;
    });

    $(document).on('keyup', '.email', function (e) {
        $('.email').val($(this).val().toLowerCase());
    });
</script>
@stack('script')
