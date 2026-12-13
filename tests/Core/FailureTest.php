<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Core;

use IanFlanagan\PhpResultObject\Core\Failure;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\BlankProductCode;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\MalformedProductCode;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\NotPositive;
use PHPUnit\Framework\TestCase;

final class FailureTest extends TestCase
{
    public function test_a_failure_holds_the_error_it_was_made_with(): void
    {
        $this->assertSame('abc', Failure::of(MalformedProductCode::fromInput('abc'))->error->input);
        $this->assertSame(-2, Failure::of(NotPositive::fromUnits(units: -2))->error->units);
    }

    public function test_a_failure_may_hold_an_error_that_carries_nothing(): void
    {
        $this->assertInstanceOf(BlankProductCode::class, Failure::of(BlankProductCode::create())->error);
    }
}
