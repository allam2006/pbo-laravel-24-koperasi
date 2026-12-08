<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when a member attempts to apply for a new loan while having an active or pending loan.
 */
class UnpaidLoanExistsException extends DomainException
{
}
