<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when a loan application amount exceeds the member's allowed loan limit.
 */
class LoanLimitExceededException extends DomainException
{
}
