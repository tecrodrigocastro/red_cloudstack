<?php

declare(strict_types=1);

namespace Cloudstack\Client;

final class AsyncJob
{
    public function __construct(
        public readonly string $jobId,
    ) {}
}
