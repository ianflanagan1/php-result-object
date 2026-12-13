<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity;

final readonly class NotPositive implements QuantityErrorUnion
{
    private function __construct(public int $units)
    {
    }

    public static function fromUnits(int $units): self
    {
        return new self($units);
    }
}
