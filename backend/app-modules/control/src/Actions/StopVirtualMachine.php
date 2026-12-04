<?php

declare(strict_types=1);

namespace Modules\Control\Actions;

use Illuminate\Support\Facades\Event;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Events\VirtualMachineActionAudited;

final readonly class StopVirtualMachine
{
    public function __construct(
        private CloudstackGateway $gateway,
    ) {}

    public function handle(string $vmId): string
    {
        $jobId = $this->gateway->stopVirtualMachine($vmId);

        Event::dispatch(new VirtualMachineActionAudited(
            action: 'stopped',
            vmId: $vmId,
            parameters: [],
            jobId: $jobId,
        ));

        return $jobId;
    }
}
