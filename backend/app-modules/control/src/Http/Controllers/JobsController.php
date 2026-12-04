<?php

declare(strict_types=1);

namespace Modules\Control\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Control\Contracts\CloudstackGateway;

final class JobsController extends Controller
{
    public function show(string $jobId, CloudstackGateway $gateway): JsonResponse
    {
        return response()->json(['data' => $gateway->pollJob($jobId)]);
    }
}
