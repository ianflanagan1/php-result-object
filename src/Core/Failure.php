<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use NoDiscard;

/**
 * The result of a function that made no value, holding why.
 *
 * @template-covariant E of ResultErrorInterface
 *
 * @implements ResultUnion<never, E>
 */
final readonly class Failure implements ResultUnion
{
    /**
     * @param  E  $error
     */
    private function __construct(public ResultErrorInterface $error)
    {
    }

    /**
     * @template F of ResultErrorInterface
     *
     * @param  F  $error
     * @return self<F>
     */
    #[NoDiscard]
    public static function of(ResultErrorInterface $error): self
    {
        return new self($error);
    }
}
