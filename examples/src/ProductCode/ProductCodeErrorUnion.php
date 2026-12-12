<?php

declare(strict_types=1);

namespace IanFlanagan\ResultObject\Examples\ProductCode;

use IanFlanagan\ResultObject\ResultErrorInterface;

/**
 * @phpstan-sealed BlankProductCode|MalformedProductCode
 */
interface ProductCodeErrorUnion extends ResultErrorInterface {}
