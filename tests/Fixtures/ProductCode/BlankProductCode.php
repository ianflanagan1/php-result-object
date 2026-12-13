<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode;

final readonly class BlankProductCode implements ProductCodeErrorUnion
{
    private function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }
}
