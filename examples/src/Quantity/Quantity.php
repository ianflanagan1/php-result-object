<?php

declare(strict_types=1);

namespace IanFlanagan\ResultObject\Examples\Quantity;

use IanFlanagan\ResultObject\Failure;
use IanFlanagan\ResultObject\ResultUnion;
use IanFlanagan\ResultObject\Success;
use IanFlanagan\ResultObject\Value;

final readonly class Quantity implements Value
{
    private function __construct(public int $units) {}

    /**
     * @return ResultUnion<self, QuantityErrorUnion>
     */
    #[\NoDiscard]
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
