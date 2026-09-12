<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Node</h1>
        <a class="btn btn-success" href="{{ route('nodes.create') }}"><i class="bi bi-plus-lg"></i> Tambah Node</a>
    </div>
    <form class="mb-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari node atau lokasi"></form>
    <div class="panel p-3 table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Node ID</th><th>Nama</th><th>Lokasi</th><th>Sensor Suhu</th><th>Sensor Kelembapan</th><th>Sensor Asap</th><th>Status</th><th>Last Seen</th><th></th></tr></thead>
            <tbody>
            @foreach($nodes as $node)
                <tr>
                    <td>{{ $node->node_id }}</td><td>{{ $node->nama_node }}</td><td>{{ $node->lokasi }}</td><td>{{ $node->deviceStatus?->suhu ?? 0 }} C</td><td>{{ $node->deviceStatus?->kelembapan ?? 0 }}%</td><td>{{ $node->deviceStatus?->asap ?? 0 }}</td><td>{{ $node->status }}</td><td>{{ $node->last_seen }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-info" href="{{ route('nodes.show', $node) }}">Detail</a>
                        <a class="btn btn-sm btn-outline-warning" href="{{ route('nodes.edit', $node) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('nodes.destroy', $node) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus node?')">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $nodes->links() }}
    </div>
</x-app-layout>
