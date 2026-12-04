<?php

declare(strict_types=1);

namespace Modules\Control\Events;

use Modules\Audit\Contracts\Auditable;
use Modules\Audit\Data\AuditRecord;

final readonly class VirtualMachineActionAudited implements Auditable
{
    /**
     * @param  array<string, mixed>  $parameters
     */
    public function __construct(
        private string $action,
        private ?string $vmId,
        private array $parameters,
        private string $jobId,
    ) {}

    public function toAuditRecord(): AuditRecord
    {
        return new AuditRecord(
            action: "control.virtual_machine.{$this->action}",
            subjectType: 'virtual_machine',
            subjectId: $this->vmId,
            after: ['parameters' => $this->parameters, 'job_id' => $this->jobId],
        );
    }
}
