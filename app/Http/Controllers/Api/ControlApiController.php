<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RelayControl;
use Illuminate\Http\JsonResponse;

class ControlApiController extends Controller
{
    public function show(): JsonResponse
    {
        $relay = RelayControl::latest()->first() ?? RelayControl::create();

        return response()->json([
            'blower' => (int) $relay->blower,
            'sirine' => (int) $relay->sirine,
        ]);
    }
}
