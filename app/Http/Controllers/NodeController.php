<?php

namespace App\Http\Controllers;

use App\Http\Requests\NodeRequest;
use App\Models\Command;
use App\Models\Node;
use App\Models\SensorLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NodeController extends Controller
{
    public function index(Request $request): View
    {
        $nodes = Node::with('status')
            ->when($request->search, fn ($query, $search) => $query->where(function ($q) use ($search): void {
                $q->where('node_id', 'like', "%{$search}%")
                    ->orWhere('nama_node', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            }))
            ->latest('last_seen')
            ->paginate(20)
            ->withQueryString();

        return view('nodes.index', compact('nodes'));
    }

    public function create(): View
    {
        return view('nodes.form', ['node' => new Node()]);
    }

    public function store(NodeRequest $request): RedirectResponse
    {
        Node::create($request->validated());

        return redirect()->route('nodes.index')->with('status', 'Node berhasil ditambahkan.');
    }

    public function show(Node $node): View
    {
        $node->load('status');

        return view('nodes.show', [
            'node' => $node,
            'nodes' => Node::orderBy('node_id')->get(),
        ]);
    }

    public function edit(Node $node): View
    {
        return view('nodes.form', compact('node'));
    }

    public function update(NodeRequest $request, Node $node): RedirectResponse
    {
        $node->update($request->validated());

        return redirect()->route('nodes.index')->with('status', 'Node berhasil diperbarui.');
    }

    public function destroy(Node $node): RedirectResponse
    {
        $node->delete();

        return redirect()->route('nodes.index')->with('status', 'Node berhasil dihapus.');
    }

    public function restart(Node $node): RedirectResponse
    {
        Command::create(['node_id' => $node->id, 'command' => 'restart', 'status' => 'pending']);

        return back()->with('status', 'Command restart dikirim untuk '.$node->node_id.'.');
    }

    public function chart(Node $node, Request $request): JsonResponse
    {
        $range = $request->query('range', '24h');
        $from = match ($range) {
            '7d' => now()->subDays(7),
            '30d' => now()->subDays(30),
            '1y' => now()->subYear(),
            default => now()->subDay(),
        };

        $logs = SensorLog::where('node_id', $node->id)
            ->where('created_at', '>=', $from)
            ->orderBy('created_at')
            ->limit(2000)
            ->get();

        return response()->json([
            'labels' => $logs->map(fn (SensorLog $log) => $log->created_at->format('d M H:i')),
            'suhu' => $logs->pluck('suhu')->map(fn ($value) => (float) $value),
            'kelembapan' => $logs->pluck('kelembapan')->map(fn ($value) => (float) $value),
            'asap' => $logs->pluck('asap'),
        ]);
    }
}
