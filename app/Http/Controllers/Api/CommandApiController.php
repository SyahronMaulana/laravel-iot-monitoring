<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Command;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommandApiController extends Controller
{
    public function next(): JsonResponse
    {
        $command = Command::with('node')->where('status', 'pending')->oldest()->first();

        if (! $command) {
            return response()->json(['command' => null]);
        }

        return response()->json([
            'command_id' => $command->id,
            'node_id' => $command->node->node_id,
            'command' => $command->command,
        ]);
    }

    public function complete(Request $request): JsonResponse
    {
        $data = $request->validate(['command_id' => ['required', 'integer', 'exists:commands,id']]);

        Command::whereKey($data['command_id'])->update(['status' => 'completed']);

        return response()->json(['success' => true]);
    }
}
