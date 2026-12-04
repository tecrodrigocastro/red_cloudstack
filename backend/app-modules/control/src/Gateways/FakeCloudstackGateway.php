<?php

declare(strict_types=1);

namespace Modules\Control\Gateways;

use Modules\Control\Contracts\CloudstackGateway;

/**
 * Gateway em memoria pros testes de feature: nao bate na rede. Os testes de
 * integracao (tests/Integration) usam SdkCloudstackGateway de verdade contra
 * o simulator.
 */
final class FakeCloudstackGateway implements CloudstackGateway
{
    /** @var list<array<string, mixed>> */
    public array $zones = [];

    /** @var list<array<string, mixed>> */
    public array $serviceOfferings = [];

    /** @var list<array<string, mixed>> */
    public array $templates = [];

    /** @var list<array<string, mixed>> */
    public array $virtualMachines = [];

    /** @var array<string, array{jobstatus: int, jobresult: array<string, mixed>}> */
    public array $jobs = [];

    /** @var list<array{action: string, vmId: ?string}> */
    public array $calls = [];

    private int $jobSequence = 0;

    public function listZones(): array
    {
        return $this->zones;
    }

    public function listServiceOfferings(): array
    {
        return $this->serviceOfferings;
    }

    public function listTemplates(string $templateFilter): array
    {
        return $this->templates;
    }

    public function listVirtualMachines(): array
    {
        return $this->virtualMachines;
    }

    public function deployVirtualMachine(
        string $zoneId,
        string $serviceOfferingId,
        ?string $templateId,
        ?string $name,
    ): string {
        $this->calls[] = ['action' => 'deploy', 'vmId' => null];

        return $this->nextJob();
    }

    public function startVirtualMachine(string $vmId): string
    {
        $this->calls[] = ['action' => 'start', 'vmId' => $vmId];

        return $this->nextJob();
    }

    public function stopVirtualMachine(string $vmId): string
    {
        $this->calls[] = ['action' => 'stop', 'vmId' => $vmId];

        return $this->nextJob();
    }

    public function rebootVirtualMachine(string $vmId): string
    {
        $this->calls[] = ['action' => 'reboot', 'vmId' => $vmId];

        return $this->nextJob();
    }

    public function destroyVirtualMachine(string $vmId): string
    {
        $this->calls[] = ['action' => 'destroy', 'vmId' => $vmId];

        return $this->nextJob();
    }

    public function pollJob(string $jobId): array
    {
        return $this->jobs[$jobId] ?? ['jobstatus' => 0, 'jobresult' => []];
    }

    private function nextJob(): string
    {
        $jobId = 'fake-job-'.++$this->jobSequence;
        $this->jobs[$jobId] = ['jobstatus' => 1, 'jobresult' => []];

        return $jobId;
    }
}
