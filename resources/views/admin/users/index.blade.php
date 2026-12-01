
@extends("layouts.admin")

@section("title", "Manajemen Staf")
@section("page_title", "Manajemen Staf")
@section("page_subtitle", "Kelola akun admin, kasir, dan owner")

@section("content")

@if(session("success"))
    <div class="alert alert-success alert-dismissible py-2 small">
        {{ session("success") }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session("error"))
    <div class="alert alert-danger alert-dismissible py-2 small">
        {{ session("error") }}
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-1"></i> Daftar Pengguna</span>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Staf
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Bergabung</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>

                            <td class="fw-medium">
                                {{ $user->name }}

                                @if($user->id === auth()->id())
                                    <span class="badge bg-light text-dark">Anda</span>
                                @endif
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if($user->role === "admin")
                                    <span class="badge bg-primary">Admin</span>
                                @elseif($user->role === "kasir")
                                    <span class="badge bg-success">Kasir</span>
                                @elseif($user->role === "owner")
                                    <span class="badge bg-warning text-dark">Owner</span>
                                @endif
                            </td>

                            <td>{{ $user->created_at->format("d/m/Y") }}</td>

                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method("DELETE")

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="card-footer">
            {{ $users->links("pagination::bootstrap-5") }}
        </div>
    @endif
</div>

@endsection
