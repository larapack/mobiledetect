# Mobile Detect for Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/mobiledetect.svg?style=flat-square)](https://packagist.org/packages/larapack/mobiledetect)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/mobiledetect.svg?style=flat-square)](https://packagist.org/packages/larapack/mobiledetect)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/mobiledetect/php.svg?style=flat-square)](https://packagist.org/packages/larapack/mobiledetect)
[![Laravel](https://img.shields.io/badge/laravel-11%20%E2%80%93%2013-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/mobiledetect/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/mobiledetect/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/mobiledetect.svg?style=flat-square)](LICENSE)

Detect **phones, tablets and desktops** in your Laravel app, with a facade and Blade directives. It's powered by [Mobile Detect](https://github.com/serbanghita/Mobile-Detect).

```blade
@phone
    <a href="tel:+4512345678">Call us</a>
@endphone

@desktop
    <p>Call us on +45 12 34 56 78</p>
@enddesktop
```

## Installation

```bash
composer require larapack/mobiledetect
```

The service provider and the `MobileDetect` facade alias are registered automatically.

## Usage

### Blade directives

| Directive | True for |
|---|---|
| `@mobile ... @endmobile` | Phones **and** tablets |
| `@phone ... @endphone` | Phones only |
| `@tablet ... @endtablet` | Tablets only |
| `@desktop ... @enddesktop` | Everything that isn't a phone or tablet |

Each directive supports `@else`:

```blade
@mobile
    @include('nav.mobile')
@else
    @include('nav.desktop')
@endmobile
```

### Facade

```php
use Larapack\MobileDetect\MobileDetect;

MobileDetect::isMobile();          // phones and tablets
MobileDetect::isTablet();
MobileDetect::is('iOS');           // any rule Mobile Detect knows
MobileDetect::isAndroidOS();       // magic methods work too
MobileDetect::version('Android');  // "14"
```

### Dependency injection

The detector is bound in the container for the current request, so you can type-hint it:

```php
use Detection\MobileDetect;

public function show(MobileDetect $detect)
{
    return view($detect->isMobile() ? 'home.mobile' : 'home');
}
```

It reads the headers of the Laravel request (not PHP's `$_SERVER`), and it's rebuilt for every request, so it works with Laravel Octane and in your tests.

See the [Mobile Detect documentation](https://github.com/serbanghita/Mobile-Detect) for every available check.

## Upgrading from 1.x

Version 1 only worked on Laravel 4. Version 2 is a rewrite:

- Remove `'MobileDetect' => 'Larapack\MobileDetect\MobileDetect'` from `config/app.php`. The alias is registered automatically.
- Call methods statically on the facade (`MobileDetect::isMobile()`, `MobileDetect::isIE()`) or inject `Detection\MobileDetect`.

## Compatibility

| larapack/mobiledetect | Laravel | PHP | Mobile Detect |
|---|---|---|---|
| 2.x | 11 – 13 | 8.2 – 8.5 | 4.x |
| 1.x | 4.x | 5.3+ | 2.8 |

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
