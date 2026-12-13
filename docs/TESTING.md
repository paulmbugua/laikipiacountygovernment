# Testing

## Baseline checks

- `composer validate --strict`
- `composer audit`
- Drupal coding standards and static analysis after custom code is introduced.
- PHPUnit and kernel tests for custom modules.
- Accessibility checks for templates and interactive components.
- Responsive smoke tests for supported browsers and devices.

The first local test run is pending completion of the vendor extraction on a supported Composer/DDEV environment.
