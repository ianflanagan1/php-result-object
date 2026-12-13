<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Core;

use IanFlanagan\PhpResultObject\Core\Results;
use IanFlanagan\PhpResultObject\Core\Success;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\ProductCode;
use PHPUnit\Framework\TestCase;

final class SuccessTest extends TestCase
{
    public function test_a_success_holds_the_value_it_was_made_with(): void
    {
        $this->assertSame('a1', Success::of('a1')->value);
        $this->assertSame(42, Success::of(value: 42)->value);
        $this->assertSame(['x' => 1, 'y' => 2], Success::of(['x' => 1, 'y' => 2])->value);
    }

    public function test_a_success_holds_a_value_object_with_its_properties(): void
    {
        $parsed = ProductCode::parse('ABC-1234');
        if (! Results::isSuccess($parsed)) {
            $this->fail('ABC-1234 is a product code');
        }

        $this->assertSame('ABC-1234', Success::of($parsed->value)->value->code);
    }
}
