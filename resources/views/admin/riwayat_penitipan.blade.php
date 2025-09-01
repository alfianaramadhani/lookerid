@extends('layouts.custom-app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-7xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Riwayat Penitipan Semua User</h1>

    <!-- Form Filter -->
    <form method="GET" action="{{ route('admin.riwayatPenitipan') }}" class="mb-6 flex flex-wrap gap-4 items-end">
        <div>
            <label for="filter_name" class="block text-sm font-medium text-gray-700">Nama User</label>
            <input type="text" name="filter_name" id="filter_name" value="{{ request('filter_name') }}" 
                class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Cari nama user...">
        </div>

        <div>
            <label for="filter_status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="filter_status" id="filter_status" 
                class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="" {{ request('filter_status') == '' ? 'selected' : '' }}>Semua</option>
                <option value="aktif" {{ request('filter_status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="selesai" {{ request('filter_status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ request('filter_status') == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
        </div>

        <div>
            <label for="filter_start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai (dari)</label>
            <input type="date" name="filter_start_date" id="filter_start_date" value="{{ request('filter_start_date') }}" 
                class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="filter_end_date" class="block text-sm font-medium text-gray-700">Tanggal Akhir (sampai)</label>
            <input type="date" name="filter_end_date" id="filter_end_date" value="{{ request('filter_end_date') }}" 
                class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <button type="submit" 
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Filter
            </button>
        </div>
    </form>

    <!-- Table Riwayat -->
    <table class="min-w-full border border-gray-300 text-sm rounded-md">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2 text-center">User</th>
                <th class="border px-4 py-2 text-center">Loker</th>
                <th class="border px-4 py-2 text-center">Waktu Mulai</th>
                <th class="border px-4 py-2 text-center">Waktu Selesai</th>
                <th class="border px-4 py-2 text-center">Durasi</th>
                <th class="border px-4 py-2 text-center">Biaya (Rp)</th>
                <th class="border px-4 py-2 text-center">Status</th>
                <th class="border px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayats as $riwayat)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2 ">{{ $riwayat->user->name ?? '-' }}</td>
                <td class="border px-4 py-2 ">{{ $riwayat->loker->kode_loker ?? '-' }}</td>
                <td class="border px-4 py-2 ">{{ \Carbon\Carbon::parse($riwayat->start_time)->format('d M Y H:i') }}</td>
                <td class="border px-4 py-2 ">{{ $riwayat->end_time ? \Carbon\Carbon::parse($riwayat->end_time)->format('d M Y H:i') : '-' }}</td>
                <td class="border px-4 py-2 ">{{ $riwayat->durasi_formatted }}</td>
                <td class="border px-4 py-2 ">{{ $riwayat->biaya ? number_format($riwayat->biaya, 0, ',', '.') : '-' }}</td>
                <td class="border px-4 py-2 capitalize">{{ $riwayat->status }}</td>
                <td class="border px-4 py-2 text-center">
                    <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}" method="POST" class="delete-riwayat-form inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center p-4">Belum ada riwayat penitipan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $riwayats->appends(request()->query())->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-riwayat-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Yakin ingin menghapus riwayat ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
