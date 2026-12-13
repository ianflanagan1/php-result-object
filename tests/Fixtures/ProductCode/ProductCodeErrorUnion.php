<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Tests\Fixtures\ProductCode;

use IanFlanagan\PhpResultObject\Core\ResultErrorInterface;

/**
 * @phpstan-sealed BlankProductCode|MalformedProductCode
 */
interface ProductCodeErrorUnion extends ResultErrorInterface
{
}
