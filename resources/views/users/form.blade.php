<x-app-layout>
    <h1 class="h3 mb-3">{{ $managedUser->exists ? 'Edit User' : 'Tambah User' }}</h1>
    <form class="panel p-3" method="POST" action="{{ $managedUser->exists ? route('users.update', $managedUser) : route('users.store') }}">
        @csrf @if($managedUser->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name', $managedUser->name) }}" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $managedUser->email) }}" required></div>
            <div class="col-md-6"><label class="form-label">Password {{ $managedUser->exists ? '(isi untuk reset)' : '' }}</label><input type="password" name="password" class="form-control" @required(! $managedUser->exists)></div>
            <div class="col-md-6"><label class="form-label">Role</label><select name="role" class="form-select"><option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin</option><option value="operator" @selected(old('role', $managedUser->role ?: 'operator') === 'operator')>Operator</option></select></div>
        </div>
        <div class="mt-3"><button class="btn btn-success">Simpan</button><a class="btn btn-outline-light" href="{{ route('users.index') }}">Batal</a></div>
    </form>
</x-app-layout>
