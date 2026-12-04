<?php

declare(strict_types=1);

namespace Modules\Control\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Control\Contracts\CloudstackGateway;

final class ServiceOfferingsController extends Controller
{
    public function index(CloudstackGateway $gateway): JsonResponse
    {
        return response()->json(['data' => $gateway->listServiceOfferings()]);
    }
}
