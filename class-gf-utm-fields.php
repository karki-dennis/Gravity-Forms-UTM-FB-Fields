<?php
if ( ! class_exists( 'GF_Field' ) ) {
    return;
}

// Include the addon framework
GFForms::include_addon_framework();

// UTM Fields Addon Class
class GF_UTM_Fields_AddOn extends GFAddOn {
    
    protected $_version = '1.0';
    protected $_min_gravityforms_version = '1.9';
    protected $_slug = 'utm-fields';
    protected $_path = 'gf-utm-fields/gf-utm-fields.php';
    protected $_full_path = __FILE__;
    protected $_title = 'UTM Fields for Gravity Forms';
    protected $_short_title = 'UTM Fields';
    
    private static $_instance = null;
    
    /**
     * Get an instance of this class.
     *
     * @return GF_UTM_Fields_AddOn
     */
    public static function get_instance() {
        if (self::$_instance == null) {
            self::$_instance = new GF_UTM_Fields_AddOn();
        }
        return self::$_instance;
    }
    
    /**
     * Handles hooks and loading of language files.
     */
    public function init() {
        parent::init();
        add_filter('gform_form_settings_fields', array($this, 'utm_form_settings'), 10, 2);
    }
    
    /**
     * Add form settings for UTM fields
     */
    public function utm_form_settings($fields, $form) {
        $fields['form_options']['fields'][] = array(
            'name'      => 'enable_utm_fields',
            'label'     => esc_html__('Enable UTM Fields', 'gf-utm-fields'),
            'type'      => 'toggle',
            'class'     => 'medium',
            'tooltip'   => esc_html__('Enable UTM tracking fields for this form. When enabled, hidden UTM fields will be automatically added to capture campaign tracking data.', 'gf-utm-fields'),
        );
        
        return $fields;
    }
    
}

// Base UTM Field Class
abstract class GF_Field_UTM_Base extends GF_Field {
    
    // Enable conditional logic support
    public function is_conditional_logic_supported() {
        return true;
    }

    // Hide from field picker by returning false
    public function get_form_editor_button() {
        return false;
    }

    // Define which settings should appear in the field editor
    public function get_form_editor_field_settings() {
        return array(
            'conditional_logic_field_setting',
            'error_message_setting',
            'label_setting',
            'admin_label_setting',
            'size_setting',
            'rules_setting',
            'visibility_setting',
            'duplicate_setting',
            'default_value_setting',
            'placeholder_setting',
            'description_setting',
            'css_class_setting',
            'label_placement_setting',
        );
    }

    // Front-end markup
    public function get_field_input( $form, $value = '', $entry = null ) {
        $field_id = "input_{$form['id']}_{$this->id}";
        $name     = "input_{$this->id}";  // Use standard Gravity Forms naming
        $val      = esc_attr( $value );
        $placeholder = $this->get_field_placeholder_attribute();
        $size_class = $this->size ? "gform_input gform_input_{$this->size}" : 'gform_input';
        
        // Add data attribute to identify UTM parameter type
        $data_utm = "data-utm-param='{$this->type}'";
        
        // Hide completely in admin/backend
        $disabled = is_admin() ? 'disabled="disabled"' : '';
        
        return "<input type='text' class='{$size_class}' id='{$field_id}' name='{$name}' value='{$val}' {$data_utm} {$disabled}/>";
    }

    // Get the submitted value for this field
    public function get_value_submission( $field_values, $get_from_post_global_var = true ) {
        $value = $this->get_input_value_submission( 'input_' . $this->id, $this->inputName, $field_values, $get_from_post_global_var );
        return $value;
    }

    // Sanitize and validate the field value
    public function get_value_save_entry( $value, $form, $input_name, $lead_id, $lead ) {
        return sanitize_text_field( $value );
    }
}

// Individual UTM Field Classes
class GF_Field_UTM_Source extends GF_Field_UTM_Base {
    public $type = 'utm_source';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Source', 'gravityforms' );
    }
}

class GF_Field_UTM_Medium extends GF_Field_UTM_Base {
    public $type = 'utm_medium';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Medium', 'gravityforms' );
    }
}

class GF_Field_UTM_Campaign extends GF_Field_UTM_Base {
    public $type = 'utm_campaign';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Campaign', 'gravityforms' );
    }
}

class GF_Field_UTM_Content extends GF_Field_UTM_Base {
    public $type = 'utm_content';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Content', 'gravityforms' );
    }
}

class GF_Field_UTM_Term extends GF_Field_UTM_Base {
    public $type = 'utm_term';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Term', 'gravityforms' );
    }
}

class GF_Field_UTM_Creative extends GF_Field_UTM_Base {
    public $type = 'utm_creative';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Creative', 'gravityforms' );
    }
}

class GF_Field_UTM_Placement extends GF_Field_UTM_Base {
    public $type = 'utm_placement';
    public function get_form_editor_field_title() {
        return esc_attr__( 'UTM Placement', 'gravityforms' );
    }
}

class GF_Field_GAD_Source extends GF_Field_UTM_Base {
    public $type = 'gad_source';
    public function get_form_editor_field_title() {
        return esc_attr__( 'GAD Source', 'gravityforms' );
    }
}

class GF_Field_GAD_Campaign_ID extends GF_Field_UTM_Base {
    public $type = 'gad_campaignid';
    public function get_form_editor_field_title() {
        return esc_attr__( 'GAD Campaign ID', 'gravityforms' );
    }
}

class GF_Field_GBraid extends GF_Field_UTM_Base {
    public $type = 'gbraid';
    public function get_form_editor_field_title() {
        return esc_attr__( 'GBraid', 'gravityforms' );
    }
}

class GF_Field_GCLID extends GF_Field_UTM_Base {
    public $type = 'gclid';
    public function get_form_editor_field_title() {
        return esc_attr__( 'GCLID', 'gravityforms' );
    }
}

class GF_Field_FBCLID extends GF_Field_UTM_Base {
    public $type = 'fbclid';
    public function get_form_editor_field_title() {
        return esc_attr__( 'FBCLID', 'gravityforms' );
    }
}

class GF_Field_MSCLID extends GF_Field_UTM_Base {
    public $type = 'msclid';
    public function get_form_editor_field_title() {
        return esc_attr__( 'MSCLID', 'gravityforms' );
    }
}

// Register all field classes
GF_Fields::register( new GF_Field_UTM_Source() );
GF_Fields::register( new GF_Field_UTM_Medium() );
GF_Fields::register( new GF_Field_UTM_Campaign() );
GF_Fields::register( new GF_Field_UTM_Content() );
GF_Fields::register( new GF_Field_UTM_Term() );
GF_Fields::register( new GF_Field_UTM_Creative() );
GF_Fields::register( new GF_Field_UTM_Placement() );
GF_Fields::register( new GF_Field_GAD_Source() );
GF_Fields::register( new GF_Field_GAD_Campaign_ID() );
GF_Fields::register( new GF_Field_GBraid() );
GF_Fields::register( new GF_Field_GCLID() );
GF_Fields::register( new GF_Field_FBCLID() );
GF_Fields::register( new GF_Field_MSCLID() );

// Automatically add/remove UTM fields based on form setting
add_filter( 'gform_form_post_get_meta', 'manage_utm_fields_in_form' );
function manage_utm_fields_in_form( $form ) {
    if ( empty( $form ) || ! is_array( $form ) ) {
        return $form;
    }

    // UTM field types to manage
    $utm_types = array(
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_content',
        'utm_term', 'utm_creative', 'utm_placement', 'gad_source',
        'gad_campaignid', 'gbraid', 'gclid', 'fbclid', 'msclid'
    );

    // Check if UTM fields are enabled for this form
    $utm_enabled = isset( $form['enable_utm_fields'] ) && ! empty( $form['enable_utm_fields'] );

    if ( $utm_enabled ) {
        // Add UTM fields if enabled
        add_utm_fields_to_form_helper( $form, $utm_types );
    } else {
        // Remove UTM fields if disabled
        remove_utm_fields_from_form_helper( $form, $utm_types );
    }

    return $form;
}

// Helper function to add UTM fields
function add_utm_fields_to_form_helper( &$form, $utm_types ) {
    // Get existing field types in the form
    $existing_types = array();
    if ( isset( $form['fields'] ) && is_array( $form['fields'] ) ) {
        foreach ( $form['fields'] as $field ) {
            if ( isset( $field->type ) ) {
                $existing_types[] = $field->type;
            }
        }
    }

    // Find the highest field ID to start from
    $max_id = 0;
    if ( isset( $form['fields'] ) && is_array( $form['fields'] ) ) {
        foreach ( $form['fields'] as $field ) {
            if ( isset( $field->id ) && $field->id > $max_id ) {
                $max_id = $field->id;
            }
        }
    }

    // Add missing UTM fields
    foreach ( $utm_types as $utm_type ) {
        if ( ! in_array( $utm_type, $existing_types ) ) {
            $max_id++;
            
            // Create field object
            $field = GF_Fields::create( array(
                'type' => $utm_type,
                'id' => $max_id,
                'label' => ucwords( str_replace( '_', ' ', $utm_type ) ),
                'adminLabel' => '',
                'isRequired' => false,
                'size' => 'medium',
                'errorMessage' => '',
                'visibility' => 'hidden', // Make fields hidden by default
                'inputs' => null,
                'formId' => $form['id'],
                'description' => '',
                'allowsPrepopulate' => false,
                'inputMask' => false,
                'inputMaskValue' => '',
                'inputType' => '',
                'labelPlacement' => '',
                'descriptionPlacement' => '',
                'subLabelPlacement' => '',
                'placeholder' => 'Enter ' . $utm_type,
                'cssClass' => '',
                'inputName' => '',
                'noDuplicates' => false,
                'defaultValue' => '',
                'conditionalLogic' => '',
                'productField' => '',
                'enablePasswordInput' => '',
                'maxLength' => '',
                'keyboardOnMobile' => '',
                'autocompleteAttribute' => '',
                'enableCopyValuesOption' => ''
            ) );

            // Add field to form
            $form['fields'][] = $field;
        }
    }
}

// Helper function to remove UTM fields
function remove_utm_fields_from_form_helper( &$form, $utm_types ) {
    if ( ! isset( $form['fields'] ) || ! is_array( $form['fields'] ) ) {
        return;
    }

    // Filter out UTM fields
    $form['fields'] = array_filter( $form['fields'], function( $field ) use ( $utm_types ) {
        return ! in_array( $field->type, $utm_types );
    } );

    // Re-index the array to maintain proper structure
    $form['fields'] = array_values( $form['fields'] );
}
