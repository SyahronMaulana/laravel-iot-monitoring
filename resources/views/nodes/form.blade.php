<x-app-layout>
    <h1 class="h3 mb-3">{{ $node->exists ? 'Edit Node' : 'Tambah Node' }}</h1>
    <form class="panel p-3" method="POST" action="{{ $node->exists ? route('nodes.update', $node) : route('nodes.store') }}">
        @csrf @if($node->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Node ID</label><input name="node_id" class="form-control" value="{{ old('node_id', $node->node_id) }}" required></div>
            <div class="col-md-6"><label class="form-label">Nama Node</label><input name="nama_node" class="form-control" value="{{ old('nama_node', $node->nama_node) }}" required></div>
            <div class="col-md-6"><label class="form-label">Lokasi</label><input name="lokasi" class="form-control" value="{{ old('lokasi', $node->lokasi) }}"></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" @selected(old('status', $node->status ?: 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $node->status) === 'inactive')>Inactive</option></select></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $node->deskripsi) }}</textarea></div>
        </div>
        <div class="mt-3"><button class="btn btn-success">Simpan</button><a class="btn btn-outline-light" href="{{ route('nodes.index') }}">Batal</a></div>
    </form>
</x-app-layout>
