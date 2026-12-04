<?php

declare(strict_types=1);

namespace Cloudstack\Client\Tests\Integration;

use Cloudstack\Client\Client;
use Cloudstack\Client\Request\CreateSnapshotRequest;
use Cloudstack\Client\Request\DeleteSnapshotRequest;
use Cloudstack\Client\Request\DeployVirtualMachineRequest;
use Cloudstack\Client\Request\DestroyVirtualMachineRequest;
use Cloudstack\Client\Request\ListAlertsRequest;
use Cloudstack\Client\Request\ListDiskOfferingsRequest;
use Cloudstack\Client\Request\ListEventsRequest;
use Cloudstack\Client\Request\ListNetworksRequest;
use Cloudstack\Client\Request\ListServiceOfferingsRequest;
use Cloudstack\Client\Request\ListSnapshotsRequest;
use Cloudstack\Client\Request\ListTemplatesRequest;
use Cloudstack\Client\Request\ListVirtualMachinesMetricsRequest;
use Cloudstack\Client\Request\ListVolumesRequest;
use Cloudstack\Client\Request\ListZonesRequest;
use Cloudstack\Client\Response\ListAlertsResponse;
use Cloudstack\Client\Response\ListDiskOfferingsResponse;
use Cloudstack\Client\Response\ListEventsResponse;
use Cloudstack\Client\Response\ListNetworksResponse;
use Cloudstack\Client\Response\ListServiceOfferingsResponse;
use Cloudstack\Client\Response\ListSnapshotsResponse;
use Cloudstack\Client\Response\ListTemplatesResponse;
use Cloudstack\Client\Response\ListVirtualMachinesMetricsResponse;
use Cloudstack\Client\Response\ListVolumesResponse;
use Cloudstack\Client\Response\ListZonesResponse;
use PHPUnit\Framework\TestCase;

/**
 * Roda contra o CloudStack Simulator do repo red_cloudstack. Pulado
 * automaticamente se as env vars de credenciais nao estiverem definidas
 * (ver ClientTest).
 */
final class StorageAndObservabilityTest extends TestCase
{
    private Client $client;

    protected function setUp(): void
    {
        $apiUrl = getenv('CLOUDSTACK_API_URL');
        $apiKey = getenv('CLOUDSTACK_API_KEY');
        $secretKey = getenv('CLOUDSTACK_SECRET_KEY');

        if (!$apiUrl || !$apiKey || !$secretKey) {
            self::markTestSkipped(
                'Defina CLOUDSTACK_API_URL, CLOUDSTACK_API_KEY e CLOUDSTACK_SECRET_KEY '
                .'(rode make bootstrap no repo red_cloudstack e exporte o .env.local).'
            );
        }

        $this->client = new Client($apiUrl, $apiKey, $secretKey);
    }

    public function test_read_only_listing_commands(): void
    {
        // So confirma que esses comandos respondem e o ITEMS_KEY de cada
        // Response bate com a resposta real (nao dependem de nenhum recurso
        // pre-existente).
        $networks = ListNetworksResponse::fromResponseBody($this->client->send(new ListNetworksRequest()));
        self::assertIsArray($networks);

        $diskOfferings = ListDiskOfferingsResponse::fromResponseBody(
            $this->client->send(new ListDiskOfferingsRequest())
        );
        self::assertIsArray($diskOfferings);

        $alerts = ListAlertsResponse::fromResponseBody($this->client->send(new ListAlertsRequest()));
        self::assertIsArray($alerts);

        $events = ListEventsResponse::fromResponseBody($this->client->send(new ListEventsRequest()));
        self::assertIsArray($events);
    }

    public function test_volume_snapshot_and_metrics_lifecycle(): void
    {
        $zoneId = ListZonesResponse::fromResponseBody($this->client->send(new ListZonesRequest()))[0]->getId();
        $offeringId = ListServiceOfferingsResponse::fromResponseBody(
            $this->client->send(new ListServiceOfferingsRequest())
        )[0]->getId();
        $templateId = ListTemplatesResponse::fromResponseBody(
            $this->client->send(new ListTemplatesRequest('featured'))
        )[0]->getId();
        self::assertNotNull($zoneId);
        self::assertNotNull($offeringId);
        self::assertNotNull($templateId);

        $deployJob = $this->client->send(
            (new DeployVirtualMachineRequest(zoneid: $zoneId, serviceofferingid: $offeringId))
                ->withTemplateid($templateId)
                ->withName('sdk-storage-test')
                ->withStartvm(true)
        );
        $deployResult = $this->client->wait($deployJob, timeoutSeconds: 180);
        $vmId = (string) $deployResult['virtualmachine']['id'];
        self::assertNotEmpty($vmId);

        try {
            $volumes = ListVolumesResponse::fromResponseBody(
                $this->client->send((new ListVolumesRequest())->withVirtualmachineid($vmId))
            );
            self::assertNotEmpty($volumes, 'VM deployada deveria ter ao menos o volume root.');
            $volumeId = $volumes[0]->getId();
            self::assertNotNull($volumeId);

            $metrics = ListVirtualMachinesMetricsResponse::fromResponseBody(
                $this->client->send((new ListVirtualMachinesMetricsRequest())->withId($vmId))
            );
            self::assertCount(1, $metrics);

            $snapshotJob = $this->client->send(new CreateSnapshotRequest(volumeid: $volumeId));
            $snapshotResult = $this->client->wait($snapshotJob, timeoutSeconds: 180);
            $snapshotId = (string) $snapshotResult['snapshot']['id'];
            self::assertNotEmpty($snapshotId);

            $snapshots = ListSnapshotsResponse::fromResponseBody($this->client->send(new ListSnapshotsRequest()));
            self::assertContains($snapshotId, array_map(
                static fn ($s) => $s->getId(),
                $snapshots,
            ));

            $deleteJob = $this->client->send(new DeleteSnapshotRequest(id: $snapshotId));
            $this->client->wait($deleteJob, timeoutSeconds: 180);
        } finally {
            $destroyJob = $this->client->send((new DestroyVirtualMachineRequest(id: $vmId))->withExpunge(true));
            $this->client->wait($destroyJob, timeoutSeconds: 180);
        }
    }
}
