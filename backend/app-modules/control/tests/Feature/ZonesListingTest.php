<?php

declare(strict_types=1);

use App\Models\User;
use Modules\Control\Contracts\CloudstackGateway;
use Modules\Control\Gateways\FakeCloudstackGateway;

it('requires authentication', function (): void {
    $this->getJson('/api/v1/zones')->assertUnauthorized();
});

it('lists zones from the gateway', function (): void {
    $fake = new FakeCloudstackGateway();
    $fake->zones = [['id' => 'zone-1', 'name' => 'Sandbox']];

    $this->app->instance(CloudstackGateway::class, $fake);

    $this->actingAs(User::factory()->create(), 'sanctum')
        ->getJson('/api/v1/zones')
        ->assertOk()
        ->assertJson(['data' => [['id' => 'zone-1', 'name' => 'Sandbox']]]);
});
