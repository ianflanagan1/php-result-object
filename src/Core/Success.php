<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use NoDiscard;
use UnitEnum;

/**
 * The result of a function that made its value.
 *
 * @template-covariant T of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
 *
 * @implements ResultUnion<T, never>
 */
final readonly class Success implements ResultUnion
{
    /**
     * @param  T  $value
     */
    private function __construct(public Value|UnitEnum|array|string|int|float|bool|null $value)
    {
    }

    /**
     * @template V of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
     *
     * @param  V  $value
     * @return self<V>
     */
    #[NoDiscard]
    public static function of(Value|UnitEnum|array|string|int|float|bool|null $value): self
    {
        return new self($value);
    }
}
