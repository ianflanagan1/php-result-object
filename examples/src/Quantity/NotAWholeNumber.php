<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Examples\Quantity;

final readonly class NotAWholeNumber implements QuantityErrorUnion
{
    private function __construct(public string $input) {}

    public static function fromInput(string $input): self
    {
        return new self($input);
    }
}
