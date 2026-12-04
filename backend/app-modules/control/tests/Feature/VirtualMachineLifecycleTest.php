<?php

declare(strict_types=1);

use App\Models\User;
use Modules\Audit\Models\AuditLog;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Gateways\FakeCloudstackGateway;

function actingGateway(): FakeCloudstackGateway
{
    $fake = new FakeCloudstackGateway();
    app()->instance(CloudstackGateway::class, $fake);
    test()->actingAs(User::factory()->create(), 'sanctum');

    return $fake;
}

it('deploys a vm and returns 202 with a job id', function (): void {
    $fake = actingGateway();

    $response = $this->postJson('/api/v1/virtual-machines', [
        'zone_id' => 'zone-1',
        'service_offering_id' => 'offering-1',
        'template_id' => 'template-1',
        'name' => 'my-vm',
    ]);

    $response->assertStatus(202)->assertJsonStructure(['data' => ['job_id']]);
    expect($fake->calls)->toHaveCount(1)->and($fake->calls[0]['action'])->toBe('deploy');
    expect(AuditLog::query()->where('action', 'control.virtual_machine.deployed')->exists())->toBeTrue();
});

it('rejects deploy without required fields', function (): void {
    actingGateway();

    $this->postJson('/api/v1/virtual-machines', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['zone_id', 'service_offering_id']);
});

it('starts, stops and reboots a vm', function (string $route, string $action, string $auditAction): void {
    $fake = actingGateway();

    $this->postJson("/api/v1/virtual-machines/vm-1/{$route}")->assertStatus(202);

    expect($fake->calls)->toHaveCount(1);
    expect($fake->calls[0])->toBe(['action' => $action, 'vmId' => 'vm-1']);
    expect(AuditLog::query()->where('subject_id', 'vm-1')->where('action', "control.virtual_machine.{$auditAction}")->exists())
        ->toBeTrue();
})->with([
    ['start', 'start', 'started'],
    ['stop', 'stop', 'stopped'],
    ['reboot', 'reboot', 'rebooted'],
]);

it('refuses to destroy a vm without confirm', function (): void {
    $fake = actingGateway();

    $this->deleteJson('/api/v1/virtual-machines/vm-1', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['confirm']);

    expect($fake->calls)->toBeEmpty();
});

it('destroys a vm with confirm true', function (): void {
    $fake = actingGateway();

    $this->deleteJson('/api/v1/virtual-machines/vm-1', ['confirm' => true])
        ->assertStatus(202)
        ->assertJsonStructure(['data' => ['job_id']]);

    expect($fake->calls)->toHaveCount(1)->and($fake->calls[0])->toBe(['action' => 'destroy', 'vmId' => 'vm-1']);
});

it('polls a job', function (): void {
    $fake = actingGateway();
    $fake->jobs['job-1'] = ['jobstatus' => 1, 'jobresult' => ['ok' => true]];

    $this->getJson('/api/v1/jobs/job-1')
        ->assertOk()
        ->assertJson(['data' => ['jobstatus' => 1, 'jobresult' => ['ok' => true]]]);
});
