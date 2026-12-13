<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode;

final readonly class MalformedProductCode implements ProductCodeErrorUnion
{
    private function __construct(public string $input)
    {
    }

    public static function fromInput(string $input): self
    {
        return new self($input);
    }
}
