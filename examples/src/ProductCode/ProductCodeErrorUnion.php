<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Examples\ProductCode;

use IanFlanagan\PhpResultObject\ResultErrorInterface;

/**
 * @phpstan-sealed BlankProductCode|MalformedProductCode
 */
interface ProductCodeErrorUnion extends ResultErrorInterface {}
