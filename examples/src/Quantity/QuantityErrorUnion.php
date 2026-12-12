<?php

declare(strict_types=1);

namespace IanFlanagan\ResultObject\Examples\Quantity;

use IanFlanagan\ResultObject\ResultErrorInterface;

/**
 * @phpstan-sealed NotAWholeNumber|NotPositive
 */
interface QuantityErrorUnion extends ResultErrorInterface {}
