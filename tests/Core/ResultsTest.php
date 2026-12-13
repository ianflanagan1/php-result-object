<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Core;

use IanFlanagan\PhpResultObject\Core\Results;
use IanFlanagan\PhpResultObject\Core\ResultUnion;
use IanFlanagan\PhpResultObject\Core\Success;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\NotPositive;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\Quantity;
use PHPUnit\Framework\TestCase;

final class ResultsTest extends TestCase
{
    public function test_a_success_is_a_success(): void
    {
        $this->assertTrue(Results::isSuccess(Quantity::parse('3')));
    }

    public function test_a_success_holding_null_or_false_is_a_success(): void
    {
        $this->assertTrue(Results::isSuccess($this->either(Success::of(value: null))));
        $this->assertTrue(Results::isSuccess($this->either(Success::of(value: false))));
    }

    public function test_a_failure_is_no_success(): void
    {
        $this->assertFalse(Results::isSuccess(Quantity::parse('0')));
        $this->assertFalse(Results::isSuccess(Quantity::parse('three')));
    }

    /**
     * The result as a function that can fail returns it, which may be either variant.
     *
     * @param  ResultUnion<bool|null, NotPositive>  $result
     * @return ResultUnion<bool|null, NotPositive>
     */
    private function either(ResultUnion $result): ResultUnion
    {
        return $result;
    }
}
