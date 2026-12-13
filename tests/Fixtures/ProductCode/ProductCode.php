<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode;

use IanFlanagan\PhpResultObject\Failure;
use IanFlanagan\PhpResultObject\ResultUnion;
use IanFlanagan\PhpResultObject\Success;
use IanFlanagan\PhpResultObject\Value;
use NoDiscard;

final readonly class ProductCode implements Value
{
    private function __construct(public string $code)
    {
    }

    /**
     * @return ResultUnion<self, ProductCodeErrorUnion>
     */
    #[NoDiscard]
    public static function parse(string $input): ResultUnion
    {
        if ($input === '') {
            return Failure::of(BlankProductCode::create());
        }

        if (preg_match('/^[A-Z]{3}-\d{4}$/', $input) !== 1) {
            return Failure::of(MalformedProductCode::fromInput($input));
        }

        return Success::of(new self($input));
    }
}
