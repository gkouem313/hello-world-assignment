<?php

declare(strict_types=1);

namespace ATM\Exception;

/**
 * Thrown when the ATM cannot satisfy a withdrawal request.
 */
class InsufficientFundsException extends ATMException
{
}
