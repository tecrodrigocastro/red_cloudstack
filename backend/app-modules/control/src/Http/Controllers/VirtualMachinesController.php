<?php

declare(strict_types=1);

namespace Modules\Control\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Control\Actions\DeployVirtualMachine;
use Modules\Control\Actions\DestroyVirtualMachine;
use Modules\Control\Actions\RebootVirtualMachine;
use Modules\Control\Actions\StartVirtualMachine;
use Modules\Control\Actions\StopVirtualMachine;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Http\Requests\DeployVirtualMachineRequest;
use Modules\Control\Http\Requests\DestroyVirtualMachineRequest;

final class VirtualMachinesController extends Controller
{
    public function index(CloudstackGateway $gateway): JsonResponse
    {
        return response()->json(['data' => $gateway->listVirtualMachines()]);
    }

    public function store(DeployVirtualMachineRequest $request, DeployVirtualMachine $action): JsonResponse
    {
        $jobId = $action->handle(
            zoneId: $request->string('zone_id')->toString(),
            serviceOfferingId: $request->string('service_offering_id')->toString(),
            templateId: $request->filled('template_id') ? $request->string('template_id')->toString() : null,
            name: $request->filled('name') ? $request->string('name')->toString() : null,
        );

        return response()->json(['data' => ['job_id' => $jobId]], 202);
    }

    public function start(string $virtualMachine, StartVirtualMachine $action): JsonResponse
    {
        return response()->json(['data' => ['job_id' => $action->handle($virtualMachine)]], 202);
    }

    public function stop(string $virtualMachine, StopVirtualMachine $action): JsonResponse
    {
        return response()->json(['data' => ['job_id' => $action->handle($virtualMachine)]], 202);
    }

    public function reboot(string $virtualMachine, RebootVirtualMachine $action): JsonResponse
    {
        return response()->json(['data' => ['job_id' => $action->handle($virtualMachine)]], 202);
    }

    public function destroy(DestroyVirtualMachineRequest $request, string $virtualMachine, DestroyVirtualMachine $action): JsonResponse
    {
        return response()->json(['data' => ['job_id' => $action->handle($virtualMachine)]], 202);
    }
}
