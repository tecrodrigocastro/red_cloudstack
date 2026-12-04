<?php

declare(strict_types=1);

namespace Modules\Audit\Contracts;

use Modules\Audit\Data\AuditRecord;

interface Auditable
{
    public function toAuditRecord(): AuditRecord;
}
