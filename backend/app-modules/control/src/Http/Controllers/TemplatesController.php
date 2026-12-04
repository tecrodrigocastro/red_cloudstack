<?php

declare(strict_types=1);

namespace Modules\Control\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Control\Contracts\CloudstackGateway;

final class TemplatesController extends Controller
{
    public function index(Request $request, CloudstackGateway $gateway): JsonResponse
    {
        $filter = (string) $request->query('filter', 'featured');

        return response()->json(['data' => $gateway->listTemplates($filter)]);
    }
}
