<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Core;

use IanFlanagan\PhpResultObject\Core\Results;
use IanFlanagan\PhpResultObject\Core\ResultUnion;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\BlankProductCode;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\MalformedProductCode;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\ProductCode;
use IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode\ProductCodeErrorUnion;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\NotAWholeNumber;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\NotPositive;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\Quantity;
use IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity\QuantityErrorUnion;
use PHPUnit\Framework\TestCase;

final class ResultUnionTest extends TestCase
{
    public function test_a_function_that_can_fail_returns_a_success_holding_what_it_made(): void
    {
        $this->assertSame('Quantity: 3', $this->describeQuantity(Quantity::parse('3')));
        $this->assertSame('Product code: ABC-1234', $this->describeProductCode(ProductCode::parse('ABC-1234')));
    }

    public function test_a_function_that_can_fail_returns_a_failure_holding_why_it_made_nothing(): void
    {
        $this->assertSame('"three" is not a whole number', $this->describeQuantity(Quantity::parse('three')));
        $this->assertSame('0 is not greater than zero', $this->describeQuantity(Quantity::parse('0')));
        $this->assertSame('-4 is not greater than zero', $this->describeQuantity(Quantity::parse('-4')));
    }

    public function test_a_caller_tells_apart_each_error_of_the_family_by_matching_on_it(): void
    {
        $this->assertSame('no product code was given', $this->describeProductCode(ProductCode::parse(input: '')));
        $this->assertSame(
            '"abc-1234" is not three capital letters, a hyphen and four digits',
            $this->describeProductCode(ProductCode::parse('abc-1234')),
        );
    }

    /**
     * What a caller says of a parsed quantity: it tells a success from a failure, and then
     * matches exhaustively on the error's own family, with no default arm.
     *
     * @param  ResultUnion<Quantity, QuantityErrorUnion>  $result
     */
    private function describeQuantity(ResultUnion $result): string
    {
        if (Results::isSuccess($result)) {
            return "Quantity: {$result->value->units}";
        }

        return match (true) {
            $result->error instanceof NotAWholeNumber => "\"{$result->error->input}\" is not a whole number",
            $result->error instanceof NotPositive => "{$result->error->units} is not greater than zero",
        };
    }

    /**
     * What a caller says of a parsed product code, as describeQuantity() does for a quantity.
     *
     * @param  ResultUnion<ProductCode, ProductCodeErrorUnion>  $result
     */
    private function describeProductCode(ResultUnion $result): string
    {
        if (Results::isSuccess($result)) {
            return "Product code: {$result->value->code}";
        }

        return match (true) {
            $result->error instanceof BlankProductCode => 'no product code was given',
            $result->error instanceof MalformedProductCode => "\"{$result->error->input}\" is not three capital letters, a hyphen and four digits",
        };
    }
}
