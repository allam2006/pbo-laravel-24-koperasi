<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when the requested loan tenor is outside the product's allowed range.
 */
class InvalidTenorException extends DomainException
{
}
