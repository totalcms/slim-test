<?php

declare(strict_types=1);

namespace TotalCMS\Slim\Test;

use PHPUnit\Framework\TestCase as BaseTestCase;
use TotalCMS\Slim\Test\Traits\AppTestTrait;

/**
 * Base test case for Slim application tests.
 */
abstract class TestCase extends BaseTestCase
{
    use AppTestTrait;
}
