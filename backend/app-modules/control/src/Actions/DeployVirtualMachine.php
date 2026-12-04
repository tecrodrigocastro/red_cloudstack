<?php

declare(strict_types=1);

namespace Modules\Control\Actions;

use Illuminate\Support\Facades\Event;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Events\VirtualMachineActionAudited;

final readonly class DeployVirtualMachine
{
    public function __construct(
        private CloudstackGateway $gateway,
    ) {}

    public function handle(
        string $zoneId,
        string $serviceOfferingId,
        ?string $templateId,
        ?string $name,
    ): string {
        $jobId = $this->gateway->deployVirtualMachine($zoneId, $serviceOfferingId, $templateId, $name);

        Event::dispatch(new VirtualMachineActionAudited(
            action: 'deployed',
            vmId: null,
            parameters: [
                'zone_id' => $zoneId,
                'service_offering_id' => $serviceOfferingId,
                'template_id' => $templateId,
                'name' => $name,
            ],
            jobId: $jobId,
        ));

        return $jobId;
    }
}
