<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

/**
 * Marks a type as one a Failure may carry, so that no string, boolean or caught exception is
 * returned as a failure. Each function's errors are a sealed family whose interface extends
 * this one, or an enum that implements it. It declares nothing, and callers never branch on it:
 * they match on the family itself. It extends Value, since every error type is a value.
 */
interface ResultErrorInterface extends Value
{
}
