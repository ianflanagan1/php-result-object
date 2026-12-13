<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\Quantity;

use IanFlanagan\PhpResultObject\Core\ResultErrorInterface;

/**
 * @phpstan-sealed NotAWholeNumber|NotPositive
 */
interface QuantityErrorUnion extends ResultErrorInterface
{
}
