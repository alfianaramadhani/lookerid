@extends('layouts.custom-app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Riwayat Penggunaan Loker</h1>

    @if($riwayat->isEmpty())
        <p class="text-gray-600">Belum ada riwayat penggunaan loker.</p>
    @else
    <div class="bg-white rounded-lg shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Loker</th>
                        <th class="px-4 py-2 text-left">Durasi</th>
                        <th class="px-4 py-2 text-left">Biaya</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $item)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            {{ \Carbon\Carbon::parse($item->end_time)->format('d M Y H:i') }}
                        </td>
                        <td class="px-4 py-2">{{ $item->loker->kode_loker }}</td>
                        <td class="px-4 py-2">{{ $item->durasi }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('user.invoice.show', $item->session_id) }}" 
                            class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                            Lihat
                            </a>
                            <a href="{{ route('user.invoice.download', $item->session_id) }}" 
                            class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">
                            Download
                            </a>
                            <form action="{{ route('user.riwayat.destroy', $item->id) }}" method="POST" class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // cegah submit langsung

        Swal.fire({
            title: 'Yakin?',
            text: "Riwayat ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // submit form jika user konfirmasi
            }
        });
    });
});
</script>
@endsection



