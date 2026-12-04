<?php

declare(strict_types=1);

namespace Cloudstack\Client\Request;

interface RequestInterface
{
    public function getCommand(): string;

    public function isAsync(): bool;

    /** @return array<string, scalar> */
    public function toArray(): array;
}
