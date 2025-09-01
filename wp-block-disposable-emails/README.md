# Block Disposable Emails (WordPress)

Blocks common disposable/temporary email domains on **user registration** and **comments**.
- Lightweight, no settings.
- Extensible via a filter to add your own domains.

## Installation
1. Download the ZIP from Releases or clone into `wp-content/plugins/`.
2. Activate **Block Disposable Emails** in **Plugins**.

## Extending the blocked list
Add to your theme (or a small must-use plugin):
```php
add_filter('atbde_blocked_domains', function($domains){
    $domains[] = 'example-temp.com';
    return $domains;
});
```

## Notes
- This plugin is a basic barrier. For forms built with Gravity Forms/Elementor/etc., consider their built-in validators too.
- Combine with other anti-spam measures (minimum submission time, Turnstile/reCAPTCHA, WAF).

## License
GPL-2.0-or-later
