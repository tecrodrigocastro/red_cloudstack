<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Sleep;

/**
 * Bate na API de verdade do CloudStack Simulator (red_cloudstack na raiz do
 * monorepo). Precisa do simulator no ar (make bootstrap) e das credenciais
 * em CLOUDSTACK_API_URL/KEY/SECRET no .env.
 */
function pollJobUntilDone(string $jobId, int $timeoutSeconds = 180): array
{
    $deadline = microtime(true) + $timeoutSeconds;
    while (microtime(true) < $deadline) {
        $body = test()->getJson("/api/v1/jobs/{$jobId}")->json('data');
        if ((int) $body['jobstatus'] !== 0) {
            return $body;
        }
        Sleep::usleep(500_000);
    }

    throw new RuntimeException("Timeout esperando o job {$jobId}");
}

beforeEach(function (): void {
    if (!config('cloudstack.api_key') || !config('cloudstack.secret_key')) {
        $this->markTestSkipped('Defina CLOUDSTACK_API_KEY/CLOUDSTACK_SECRET_KEY (make bootstrap no red_cloudstack).');
    }

    $this->actingAs(User::factory()->create(), 'sanctum');
});

it('deploys, starts, stops and destroys a vm against the real simulator', function (): void {
    $zoneId = $this->getJson('/api/v1/zones')->json('data.0.id');
    $offeringId = $this->getJson('/api/v1/service-offerings')->json('data.0.id');
    $templateId = $this->getJson('/api/v1/templates?filter=featured')->json('data.0.id');

    expect($zoneId)->not->toBeNull();
    expect($offeringId)->not->toBeNull();
    expect($templateId)->not->toBeNull();

    $deployJob = $this->postJson('/api/v1/virtual-machines', [
        'zone_id' => $zoneId,
        'service_offering_id' => $offeringId,
        'template_id' => $templateId,
        'name' => 'backend-integration-test',
    ])->assertStatus(202)->json('data.job_id');

    $deployResult = pollJobUntilDone($deployJob);
    $vmId = $deployResult['jobresult']['virtualmachine']['id'];
    expect($vmId)->not->toBeEmpty();

    try {
        $stopJob = $this->postJson("/api/v1/virtual-machines/{$vmId}/stop")
            ->assertStatus(202)->json('data.job_id');
        pollJobUntilDone($stopJob);

        $startJob = $this->postJson("/api/v1/virtual-machines/{$vmId}/start")
            ->assertStatus(202)->json('data.job_id');
        pollJobUntilDone($startJob);
    } finally {
        $destroyJob = $this->deleteJson("/api/v1/virtual-machines/{$vmId}", ['confirm' => true])
            ->assertStatus(202)->json('data.job_id');
        pollJobUntilDone($destroyJob);
    }
});
