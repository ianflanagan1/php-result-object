<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity;

use IanFlanagan\PhpResultObject\Failure;
use IanFlanagan\PhpResultObject\ResultUnion;
use IanFlanagan\PhpResultObject\Success;
use IanFlanagan\PhpResultObject\Value;
use NoDiscard;

final readonly class Quantity implements Value
{
    private function __construct(public int $units)
    {
    }

    /**
     * @return ResultUnion<self, QuantityErrorUnion>
     */
    #[NoDiscard]
    public static function parse(string $input): ResultUnion
    {
        if (preg_match('/^-?\d+$/', $input) !== 1) {
            return Failure::of(NotAWholeNumber::fromInput($input));
        }

        $units = (int) $input;

        if ($units <= 0) {
            return Failure::of(NotPositive::fromUnits($units));
        }

        return Success::of(new self($units));
    }
}
