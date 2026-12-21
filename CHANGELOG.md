# Changelog

All notable changes to `larapack/mobiledetect` are documented in this file.

## [2.0.0] - Unreleased

A rewrite for modern Laravel. See "Upgrading from 1.x" in the README.

### Added
- Support for Laravel 11 – 13, PHP 8.2 – 8.5 and Mobile Detect 4.x.
- Automatic package discovery for the service provider and the `MobileDetect` alias.
- `@mobile`, `@phone`, `@tablet` and `@desktop` Blade directives.
- `Detection\MobileDetect` can be injected, and is also bound as `mobile-detect`.
- Reads headers from the Laravel request and is rebuilt for every request, so it works with Octane and in tests.
- Test suite and GitHub Actions CI.
- README with badges, usage guide and upgrade notes; CHANGELOG and CONTRIBUTING guide.

### Removed
- Laravel 4 support. Version 1.x stays available for Laravel 4 apps.

## [1.0] - 2015-06-10

- Initial release for Laravel 4.
