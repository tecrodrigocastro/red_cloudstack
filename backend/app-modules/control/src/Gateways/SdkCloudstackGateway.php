<?php

declare(strict_types=1);

namespace Modules\Control\Gateways;

use Cloudstack\Client\AsyncJob;
use Cloudstack\Client\Client;
use Cloudstack\Client\Request\DeployVirtualMachineRequest;
use Cloudstack\Client\Request\DestroyVirtualMachineRequest;
use Cloudstack\Client\Request\ListServiceOfferingsRequest;
use Cloudstack\Client\Request\ListTemplatesRequest;
use Cloudstack\Client\Request\ListVirtualMachinesRequest;
use Cloudstack\Client\Request\ListZonesRequest;
use Cloudstack\Client\Request\QueryAsyncJobResultRequest;
use Cloudstack\Client\Request\RebootVirtualMachineRequest;
use Cloudstack\Client\Request\StartVirtualMachineRequest;
use Cloudstack\Client\Request\StopVirtualMachineRequest;
use Cloudstack\Client\Response\ListServiceOfferingsResponse;
use Cloudstack\Client\Response\ListTemplatesResponse;
use Cloudstack\Client\Response\ListVirtualMachinesResponse;
use Cloudstack\Client\Response\ListZonesResponse;
use LogicException;
use Modules\Control\Contracts\CloudstackGateway;

final readonly class SdkCloudstackGateway implements CloudstackGateway
{
    public function __construct(
        private Client $client,
    ) {}

    public function listZones(): array
    {
        $body = $this->client->send(new ListZonesRequest());

        return array_values(array_map(
            static fn (ListZonesResponse $zone): array => $zone->toArray(),
            ListZonesResponse::fromResponseBody((array) $body),
        ));
    }

    public function listServiceOfferings(): array
    {
        $body = $this->client->send(new ListServiceOfferingsRequest());

        return array_values(array_map(
            static fn (ListServiceOfferingsResponse $offering): array => $offering->toArray(),
            ListServiceOfferingsResponse::fromResponseBody((array) $body),
        ));
    }

    public function listTemplates(string $templateFilter): array
    {
        $body = $this->client->send(new ListTemplatesRequest($templateFilter));

        return array_values(array_map(
            static fn (ListTemplatesResponse $template): array => $template->toArray(),
            ListTemplatesResponse::fromResponseBody((array) $body),
        ));
    }

    public function listVirtualMachines(): array
    {
        $body = $this->client->send(new ListVirtualMachinesRequest());

        return array_values(array_map(
            static fn (ListVirtualMachinesResponse $vm): array => $vm->toArray(),
            ListVirtualMachinesResponse::fromResponseBody((array) $body),
        ));
    }

    public function deployVirtualMachine(
        string $zoneId,
        string $serviceOfferingId,
        ?string $templateId,
        ?string $name,
    ): string {
        $request = new DeployVirtualMachineRequest(zoneid: $zoneId, serviceofferingid: $serviceOfferingId);

        if ($templateId !== null) {
            $request = $request->withTemplateid($templateId);
        }
        if ($name !== null) {
            $request = $request->withName($name);
        }

        return $this->jobId($this->client->send($request));
    }

    public function startVirtualMachine(string $vmId): string
    {
        return $this->jobId($this->client->send(new StartVirtualMachineRequest(id: $vmId)));
    }

    public function stopVirtualMachine(string $vmId): string
    {
        return $this->jobId($this->client->send(new StopVirtualMachineRequest(id: $vmId)));
    }

    public function rebootVirtualMachine(string $vmId): string
    {
        return $this->jobId($this->client->send(new RebootVirtualMachineRequest(id: $vmId)));
    }

    public function destroyVirtualMachine(string $vmId): string
    {
        $request = (new DestroyVirtualMachineRequest(id: $vmId))->withExpunge(true);

        return $this->jobId($this->client->send($request));
    }

    public function pollJob(string $jobId): array
    {
        $request = (new QueryAsyncJobResultRequest())->withJobId($jobId);

        /** @var array{jobstatus: int, jobresult: array<string, mixed>} */
        return $this->client->send($request);
    }

    /** @param array<string, mixed>|AsyncJob $result */
    private function jobId(array|AsyncJob $result): string
    {
        throw_unless($result instanceof AsyncJob, LogicException::class, 'Comando esperado como assincrono nao devolveu AsyncJob.');

        return $result->jobId;
    }
}
