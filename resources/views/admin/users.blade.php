@extends('layouts.custom-app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-7xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Daftar User</h1>

    <div class="overflow-x-auto rounded border border-gray-300">
        <table class="min-w-full border border-gray-300 text-sm rounded-md">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left ">ID</th>
                    <th class="border px-4 py-2 text-left ">Nama</th>
                    <th class="border px-4 py-2 text-left ">Email</th>
                    <th class="border px-4 py-2 text-left ">Role</th>
                    <th class="border px-4 py-2 text-left ">Tanggal Dibuat</th>
                    <th class="border px-4 py-2 text-center ">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">{{ $user->id }}</td>
                    <td class="border px-4 py-2">{{ $user->name }}</td>
                    <td class="border px-4 py-2">{{ $user->email }}</td>
                    <td class="border px-4 py-2 capitalize">{{ $user->role ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $user->created_at->format('d-m-Y H:i') }}</td>
                    <td class="border px-4 py-2 text-center">
                        <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 font-semibold text-sm"
                                data-id="{{ $user->id }}">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500 italic">Tidak ada user ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->appends(request()->query())->links() }}
    </div>
</div>

<script>
document.querySelectorAll('button[data-id]').forEach(button => {
    button.addEventListener('click', () => {
        const userId = button.getAttribute('data-id');
        Swal.fire({
            title: 'Yakin ingin menghapus user ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${userId}`).submit();
            }
        });
    });
});
</script>

@endsection
