jQuery(document).ready(function ($) {
    $('input[name="test_type"]').change(function () {
        var type = $(this).val();

        // Hide all fields first
        $('.single-ip-fields, .batch-ip-fields, .email-fields, .ip-check-fields').hide();

        // Show relevant fields based on selection
        switch (type) {
            case 'single_ip':
                $('.single-ip-fields, .ip-check-fields').show();
                break;
            case 'batch_ip':
                $('.batch-ip-fields, .ip-check-fields').show();
                break;
            case 'email':
                $('.email-fields').show();
                break;
        }
    });

    // Initialize view based on current selection
    $('input[name="test_type"]:checked').change();
});