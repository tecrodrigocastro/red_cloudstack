<?php

declare(strict_types=1);

namespace Modules\Control\Contracts;

interface CloudstackGateway
{
    /** @return list<array<string, mixed>> */
    public function listZones(): array;

    /** @return list<array<string, mixed>> */
    public function listServiceOfferings(): array;

    /** @return list<array<string, mixed>> */
    public function listTemplates(string $templateFilter): array;

    /** @return list<array<string, mixed>> */
    public function listVirtualMachines(): array;

    public function deployVirtualMachine(
        string $zoneId,
        string $serviceOfferingId,
        ?string $templateId,
        ?string $name,
    ): string;

    public function startVirtualMachine(string $vmId): string;

    public function stopVirtualMachine(string $vmId): string;

    public function rebootVirtualMachine(string $vmId): string;

    public function destroyVirtualMachine(string $vmId): string;

    /** @return array{jobstatus: int, jobresult: array<string, mixed>} */
    public function pollJob(string $jobId): array;
}
