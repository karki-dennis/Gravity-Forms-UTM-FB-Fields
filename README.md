# Gravity Forms – UTM Fields

A WordPress plugin that automatically adds UTM tracking fields to all Gravity Forms and populates them from URL parameters for seamless campaign tracking.

## Description

This plugin enhances Gravity Forms by automatically adding hidden UTM tracking fields to every form on your site. The fields are populated from URL parameters when visitors arrive at your forms, allowing you to track the source, medium, campaign, and other marketing attribution data without any manual setup.

## Features

- **Automatic Field Addition**: UTM fields are automatically added to all Gravity Forms
- **Invisible to Admins**: Fields are completely hidden in the WordPress admin and form editor
- **Frontend Functionality**: Fields remain fully functional for visitors and data collection
- **No Manual Setup**: Zero configuration required - works out of the box
- **Comprehensive Tracking**: Supports 11 different UTM and Google Ads parameters
- **Conditional Logic Support**: UTM fields work with Gravity Forms conditional logic
- **AJAX Compatible**: Works with AJAX-enabled forms and multi-page forms

## Supported UTM Parameters

The plugin automatically tracks the following parameters:

### Standard UTM Parameters
- `utm_source` - Identifies the source (e.g., google, newsletter)
- `utm_medium` - Identifies the medium (e.g., cpc, banner, email)
- `utm_campaign` - Identifies the campaign name
- `utm_content` - Identifies the specific content or ad
- `utm_term` - Identifies search terms

### Extended UTM Parameters
- `utm_creative` - Identifies the creative variation
- `utm_placement` - Identifies the placement location

### Google Ads Parameters
- `gad_source` - Google Ads source identifier
- `gad_campaignid` - Google Ads campaign ID
- `gbraid` - Google Ads enhanced conversions identifier
- `gclid` - Google Click Identifier

## Installation

1. Download or clone this repository
2. Upload the `gf-utm-fields` folder to your `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. That's it! UTM fields will automatically be added to all your Gravity Forms

## Requirements

- WordPress 5.0 or higher
- Gravity Forms plugin (any recent version)
- PHP 7.4 or higher

## How It Works

### Automatic Field Addition
The plugin uses the `gform_form_post_get_meta` filter to automatically inject UTM fields into every Gravity Form when it's loaded. This happens transparently without modifying your existing forms.

### URL Parameter Population
When a visitor arrives at a page with URL parameters like:
```
https://yoursite.com/contact/?utm_source=google&utm_medium=cpc&utm_campaign=summer2024
```

The JavaScript automatically populates the corresponding hidden fields with these values.

### Data Storage
UTM data is stored with each form entry, allowing you to:
- View UTM data in the Gravity Forms entries
- Export UTM data with form submissions
- Use UTM data in notifications and confirmations
- Integrate UTM data with third-party services

## Usage Examples

### Basic Campaign Tracking
```
https://yoursite.com/signup/?utm_source=facebook&utm_medium=social&utm_campaign=product_launch
```

### Google Ads Tracking
```
https://yoursite.com/contact/?utm_source=google&utm_medium=cpc&gclid=abc123&gad_source=1
```

### Email Campaign Tracking
```
https://yoursite.com/newsletter/?utm_source=mailchimp&utm_medium=email&utm_campaign=weekly_newsletter&utm_content=header_cta
```

## Technical Details

### File Structure
```
gf-utm-fields/
├── gf-utm-fields.php              # Main plugin file
├── class-gf-utm-fields.php        # UTM field classes
├── gf-utm-fields.js               # Frontend JavaScript
└── README.md                      # This file
```

### Field Implementation
- Fields use standard Gravity Forms field architecture
- Each UTM parameter has its own field class extending `GF_Field_UTM_Base`
- Fields are hidden from the form editor using `get_form_editor_button()` returning `false`
- Admin visibility is controlled via CSS in the backend

### JavaScript Integration
- Uses `data-utm-param` attributes for field identification
- Supports Gravity Forms conditional logic triggers
- Compatible with AJAX forms and multi-page forms
- Runs on both `document.ready` and `gform_post_render` events

## Advanced Configuration

### Customizing UTM Parameters
To modify which UTM parameters are tracked, edit the `$utm_types` array in the `add_utm_fields_to_form()` function in `class-gf-utm-fields.php`.

### Conditional Logic
UTM fields fully support Gravity Forms conditional logic. You can create rules based on UTM values to show/hide fields or sections.

### Form Notifications
UTM data can be included in form notifications using merge tags like `{utm_source:1}` where the number corresponds to the field ID.

## Troubleshooting

### UTM Fields Not Appearing in Entries
- Ensure the plugin is activated
- Check that URL parameters match the supported parameter names
- Verify JavaScript is not being blocked

### Fields Visible in Admin
- Clear any caching plugins
- Check that the admin CSS is loading properly
- Ensure you're viewing the form editor, not the frontend

### Values Not Populating
- Check browser console for JavaScript errors
- Verify URL parameters are properly formatted
- Ensure jQuery is loaded on your site

## Developer Hooks

### Filters
- `gform_form_post_get_meta` - Used to add UTM fields to forms

### Actions
- `gform_enqueue_scripts` - Used to enqueue frontend JavaScript
- `gform_editor_js` - Used to enqueue admin JavaScript
- `admin_head` - Used to add admin CSS

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the GPL v2 or later - see the WordPress.org plugin repository for details.

## Support

For support questions and bug reports, please create an issue in this repository.

## Author

**Digital Roo**

[https://digitalroo.co.uk/](https://digitalroo.co.uk/)

---

*This plugin seamlessly integrates UTM tracking with Gravity Forms, providing valuable marketing attribution data without any setup complexity.* 