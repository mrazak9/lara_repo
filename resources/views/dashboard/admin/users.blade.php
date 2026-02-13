@extends('layouts.dashboard')

@section('title', 'Users & Roles')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Users & Roles</h2>
        <p class="text-muted mb-0">Kelola role user untuk akses dashboard.</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role?->value ?? '-' }}</td>
                        <td class="text-end">
                            <form method="post" action="{{ route('dashboard.admin.users.role.update', $user->id) }}" class="d-inline-flex gap-2">
                                @csrf
                                @method('patch')
                                <select name="role" class="form-select form-select-sm">
                                    @foreach(['super_admin','admin_perpus','editor','reviewer','depositor'] as $role)
                                        <option value="{{ $role }}" @selected(($user->role?->value ?? '') === $role)>{{ $role }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary" type="submit" data-loading-text="Saving...">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table-empty">
                            <strong>Belum ada user untuk dikelola.</strong>
                            Tambahkan akun melalui seeder atau proses registrasi, lalu atur rolenya di sini.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
