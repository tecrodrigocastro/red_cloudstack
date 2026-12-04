<?php

declare(strict_types=1);

namespace Cloudstack\Client\Exception;

use RuntimeException;

final class ApiException extends RuntimeException
{
    public function __construct(
        public readonly int $errorCode,
        string $errorText,
    ) {
        parent::__construct($errorText, $errorCode);
    }
}
