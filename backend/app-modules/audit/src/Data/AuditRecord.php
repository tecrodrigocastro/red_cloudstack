<?php

declare(strict_types=1);

namespace Modules\Audit\Data;

final readonly class AuditRecord
{
    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function __construct(
        public string $action,
        public ?string $subjectType = null,
        public ?string $subjectId = null,
        public ?array $before = null,
        public ?array $after = null,
    ) {}
}
