// Populate UTM fields in Gravity Forms from URL parameters
(function($) {
    'use strict';
    
    function populateUtmFields() {
        // Get UTM parameters from localized data or fallback to default
        var utmParams = (typeof gfUtmFields !== 'undefined' && gfUtmFields.utmParams) 
            ? gfUtmFields.utmParams 
            : ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'utm_creative', 'utm_placement', 'gad_source', 'gad_campaignid', 'gbraid', 'gclid', 'fbclid', 'msclid'];
        
        var urlParams = new URLSearchParams(window.location.search);
        
        utmParams.forEach(function(utmParam) {
            var value = urlParams.get(utmParam);
            if (value !== null && value !== '') {
                // Find input using data attribute (our preferred method)
                var input = $('input[data-utm-param="' + utmParam + '"]');
                
                if (input.length > 0) {
                    input.val(value);
                    
                    // Trigger change events for conditional logic
                    input.trigger('change');
                    input.trigger('input');
                    
                    // For Gravity Forms specific events
                    if (typeof gf_input_change === 'function' && typeof gfUtmFields !== 'undefined') {
                        var fieldId = input.closest('.gfield').attr('id');
                        if (fieldId) {
                            var fieldNumber = fieldId.replace('field_' + gfUtmFields.formId + '_', '');
                            gf_input_change(input[0], gfUtmFields.formId, fieldNumber);
                        }
                    }
                    
                    console.log('UTM field populated:', utmParam, '=', value);
                } else {
                    console.log('UTM field not found:', utmParam);
                }
            }
        });
    }
    
    // Run when document is ready
    $(document).ready(function() {
        populateUtmFields();
    });
    
    // Also run after AJAX form loads (for multi-page forms)
    $(document).on('gform_post_render', function() {
        populateUtmFields();
    });
    
})(jQuery); 