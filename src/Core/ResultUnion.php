<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use UnitEnum;

/**
 * What a function that can fail returns: a Success holding the value it made, or a Failure
 * holding why it made none. A caller tells the two apart with Results::isSuccess(), which keeps
 * the type arguments that `instanceof Success` drops, and then matches exhaustively on the
 * error's own sealed family.
 *
 * Both are values, so the shared equality function compares two results by what they hold. The
 * value a Success holds is what that function compares: a value, an enum case, an array, a
 * scalar or null, never a standard-library or third-party object.
 *
 * Each variant has only the type argument it holds, and never for the other: both are
 * covariant, so a Success<T> is a ResultUnion<T, E> for every E, and a Failure<E> one for
 * every T.
 *
 * @template-covariant T of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
 * @template-covariant E of ResultErrorInterface
 *
 * @phpstan-sealed Success|Failure
 */
interface ResultUnion extends Value
{
}
