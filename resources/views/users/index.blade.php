<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">User Management</h1>
        <a class="btn btn-success" href="{{ route('users.create') }}"><i class="bi bi-plus-lg"></i> Tambah User</a>
    </div>
    <div class="panel p-3 table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th></th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td><span class="badge text-bg-dark border">{{ $user->role }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-warning" href="{{ route('users.edit', $user) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('users.destroy', $user) }}">@csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user?')">Hapus</button></form></td></tr>
            @endforeach
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
</x-app-layout>
