<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Core;

use IanFlanagan\PhpResultObject\Core\Failure;
use IanFlanagan\PhpResultObject\Core\Success;
use IanFlanagan\PhpResultObject\Core\Value;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\NotPositive;
use PHPUnit\Framework\TestCase;

final class ValueTest extends TestCase
{
    public function test_every_result_is_a_value(): void
    {
        $this->assertInstanceOf(Value::class, Success::of(value: 1));
        $this->assertInstanceOf(Value::class, Failure::of(NotPositive::fromUnits(units: 0)));
    }

    public function test_every_error_a_failure_may_hold_is_a_value(): void
    {
        $this->assertInstanceOf(Value::class, NotPositive::fromUnits(units: 0));
    }
}
