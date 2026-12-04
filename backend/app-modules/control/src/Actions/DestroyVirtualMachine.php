<?php

declare(strict_types=1);

namespace Modules\Control\Actions;

use Illuminate\Support\Facades\Event;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Events\VirtualMachineActionAudited;

final readonly class DestroyVirtualMachine
{
    public function __construct(
        private CloudstackGateway $gateway,
    ) {}

    public function handle(string $vmId): string
    {
        $jobId = $this->gateway->destroyVirtualMachine($vmId);

        Event::dispatch(new VirtualMachineActionAudited(
            action: 'destroyed',
            vmId: $vmId,
            parameters: [],
            jobId: $jobId,
        ));

        return $jobId;
    }
}
