<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use UnitEnum;

/**
 * The functions over a ResultUnion. The class only holds them, since Composer autoloads classes
 * and not functions. It has no state, and nothing builds one.
 */
final readonly class Results
{
    private function __construct()
    {
    }

    /**
     * Whether the result is a Success. It narrows the result to its variant without losing its
     * type arguments, which `instanceof Success` drops.
     *
     * @template T of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
     * @template E of ResultErrorInterface
     *
     * @param  ResultUnion<T, E>  $result
     *
     * @phpstan-assert-if-true Success<T> $result
     * @phpstan-assert-if-false Failure<E> $result
     */
    public static function isSuccess(ResultUnion $result): bool
    {
        return $result instanceof Success;
    }
}
