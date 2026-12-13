<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

/**
 * Marks a type as a value: a value object, a sealed union or an error type, whose public
 * properties are all its data. Every such type implements it, a sealed union by its interface
 * extending it. It declares nothing. It is how the shared equality function tells a value, whose
 * properties it compares, from any other object, which it can't see into. An enum needs no mark:
 * PHP's own UnitEnum tells one.
 */
interface Value
{
}
