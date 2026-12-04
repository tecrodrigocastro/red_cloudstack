<?php

declare(strict_types=1);

namespace Cloudstack\Client\Tests\Integration;

use Cloudstack\Client\Client;
use Cloudstack\Client\Request\DeployVirtualMachineRequest;
use Cloudstack\Client\Request\DestroyVirtualMachineRequest;
use Cloudstack\Client\Request\ListServiceOfferingsRequest;
use Cloudstack\Client\Request\ListTemplatesRequest;
use Cloudstack\Client\Request\ListZonesRequest;
use Cloudstack\Client\Request\StartVirtualMachineRequest;
use Cloudstack\Client\Request\StopVirtualMachineRequest;
use Cloudstack\Client\Response\ListServiceOfferingsResponse;
use Cloudstack\Client\Response\ListTemplatesResponse;
use Cloudstack\Client\Response\ListZonesResponse;
use PHPUnit\Framework\TestCase;

/**
 * Roda contra o CloudStack Simulator do repo red_cloudstack
 * (`make bootstrap` la gera as credenciais usadas aqui). Pulado
 * automaticamente se as env vars nao estiverem definidas.
 */
final class ClientTest extends TestCase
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

    public function test_full_virtual_machine_lifecycle(): void
    {
        $zones = ListZonesResponse::fromResponseBody($this->client->send(new ListZonesRequest()));
        self::assertNotEmpty($zones, 'Nenhuma zone encontrada — rode make bootstrap no red_cloudstack primeiro.');
        $zoneId = $zones[0]->getId();
        self::assertNotNull($zoneId);

        $offerings = ListServiceOfferingsResponse::fromResponseBody(
            $this->client->send(new ListServiceOfferingsRequest())
        );
        self::assertNotEmpty($offerings, 'Nenhum service offering encontrado.');
        $offeringId = $offerings[0]->getId();
        self::assertNotNull($offeringId);

        $templates = ListTemplatesResponse::fromResponseBody(
            $this->client->send((new ListTemplatesRequest('featured')))
        );
        self::assertNotEmpty($templates, 'Nenhum template encontrado.');
        $templateId = $templates[0]->getId();
        self::assertNotNull($templateId);

        $deployJob = $this->client->send(
            (new DeployVirtualMachineRequest(zoneid: $zoneId, serviceofferingid: $offeringId))
                ->withTemplateid($templateId)
                ->withName('sdk-integration-test')
                ->withStartvm(false)
        );
        $deployResult = $this->client->wait($deployJob, timeoutSeconds: 180);
        // O jobresult de deployVirtualMachine vem aninhado sob a chave do
        // tipo de recurso: {"virtualmachine": {...}}.
        $vmId = (string) $deployResult['virtualmachine']['id'];
        self::assertNotEmpty($vmId);

        try {
            $startJob = $this->client->send((new StartVirtualMachineRequest(id: $vmId)));
            $this->client->wait($startJob, timeoutSeconds: 180);

            $stopJob = $this->client->send((new StopVirtualMachineRequest(id: $vmId)));
            $this->client->wait($stopJob, timeoutSeconds: 180);
        } finally {
            // expunge=true evita deixar a VM em estado "Destroyed" ocupando
            // o hostname, o que quebraria a proxima execucao deste teste.
            $destroyJob = $this->client->send((new DestroyVirtualMachineRequest(id: $vmId))->withExpunge(true));
            $this->client->wait($destroyJob, timeoutSeconds: 180);
        }
    }
}
