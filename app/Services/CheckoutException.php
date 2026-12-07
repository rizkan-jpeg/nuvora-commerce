<?php

namespace App\Services;

use RuntimeException;

/** A business-rule failure that should be shown to the customer as-is. */
class CheckoutException extends RuntimeException {}
