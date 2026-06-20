<?php

namespace App\Http\Controllers;

use App\Http\Requests\RelayControlRequest;
use App\Models\RelayControl;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ControlPanelController extends Controller
{
    public function index(): View
    {
        return view('control.index', ['relay' => RelayControl::latest()->first() ?? RelayControl::create()]);
    }

    public function status(): JsonResponse
    {
        return response()->json(RelayControl::latest()->first() ?? RelayControl::create());
    }

    public function update(RelayControlRequest $request): JsonResponse
    {
        $relay = RelayControl::create([
            'blower' => $request->boolean('blower'),
            'sirine' => $request->boolean('sirine'),
            'updated_by' => $request->user()->id,
        ]);

        return response()->json($relay);
    }
}
