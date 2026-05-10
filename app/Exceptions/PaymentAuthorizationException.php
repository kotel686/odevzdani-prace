<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when the payment driver rejects a checkout authorization attempt.
 */
class PaymentAuthorizationException extends RuntimeException
{
}
