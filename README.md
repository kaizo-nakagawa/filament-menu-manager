# A filament plugin for creating and managing menus

[![Latest Version on Packagist](https://img.shields.io/packagist/v/kaizo-nakagawa/filament-menu-manager.svg?style=flat-square)](https://packagist.org/packages/kaizo-nakagawa/filament-menu-manager)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/kaizo-nakagawa/filament-menu-manager/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/kaizo-nakagawa/filament-menu-manager/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/kaizo-nakagawa/filament-menu-manager/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/kaizo-nakagawa/filament-menu-manager/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/kaizo-nakagawa/filament-menu-manager.svg?style=flat-square)](https://packagist.org/packages/kaizo-nakagawa/filament-menu-manager)



This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Installation

You can install the package via composer:

```bash
composer require kaizo-nakagawa/filament-menu-manager
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="filament-menu-manager-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="filament-menu-manager-config"
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="filament-menu-manager-views"
```

This is the contents of the published config file:

```php
return [
];
```

## Usage

```php
$filamentMenuManager = new KaizoNakagawa\FilamentMenuManager();
echo $filamentMenuManager->echoPhrase('Hello, KaizoNakagawa!');
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Kaizo Nakagawa](https://github.com/kaizo-nakagawa)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
