# Slim Test Helper

[![Packagist Version][icon-packagist]][link-packagist]
[![PHP from Packagist][icon-php-version]][link-packagist]
[![Packagist Downloads][icon-downloads]][link-packagist]
[![Tests Status][icon-workflow]][link-workflow]
[![Coverage Status][icon-coverage]][link-coverage]
[![License][icon-license]][link-license]

> Slim Framework test helper built on top of the PHPUnit test framework

> [!NOTE]
> This is a maintained fork of [nekofar/slim-test](https://github.com/nekofar/slim-test) adding HEAD request support and file-upload testing, published as `totalcms/slim-test`.

This library inspired by the [Illuminate Testing](https://github.com/illuminate/testing) component.

## Installation

To get started, install the package using composer:

```bash
composer require totalcms/slim-test --dev
```

Requires Slim Framework 4, PHPUnit 13 and PHP 8.4.1 or newer. For PHPUnit 11 and PHP 8.1 to 8.3, use version 4.

## Usage

```php
use TotalCMS\Slim\Test\Traits\AppTestTrait;
use PHPUnit\Framework\TestCase as BaseTestCase;

class TestCase extends BaseTestCase 
{
    use AppTestTrait;
    
    protected function setUp(): void
    {
        $app = require __DIR__ . '/../config/bootstrap.php';
        
        $this->setUpApp($app);
    }
    
    public function testHomePage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Welcome');
    }
}
```

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

---
[icon-packagist]: https://img.shields.io/packagist/v/totalcms/slim-test.svg
[icon-php-version]: https://img.shields.io/packagist/php-v/totalcms/slim-test.svg
[icon-coverage]: https://codecov.io/gh/totalcms/slim-test/graph/badge.svg
[icon-license]: https://img.shields.io/github/license/totalcms/slim-test.svg
[icon-workflow]: https://img.shields.io/github/actions/workflow/status/totalcms/slim-test/tests.yml
[icon-downloads]: https://img.shields.io/packagist/dt/totalcms/slim-test

[link-packagist]: https://packagist.org/packages/totalcms/slim-test
[link-coverage]: https://codecov.io/gh/totalcms/slim-test
[link-license]: https://github.com/totalcms/slim-test/blob/master/LICENSE.md
[link-workflow]: https://github.com/totalcms/slim-test/actions/workflows/tests.yml
