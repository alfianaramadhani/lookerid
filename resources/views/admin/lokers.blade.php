@extends('layouts.custom-app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Kelola Loker</h1>

        {{-- Tombol Tambah Loker --}}
       <button id="btnTambah" class="btn btn-primary bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Tambah Loker</button>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
        <table class="min-w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-2 border text-left">Kode Loker</th>
                    <th class="px-4 py-2 border text-left">Nama User</th>
                    <th class="px-4 py-2 border text-left">Status</th>
                    <th class="px-4 py-2 border text-left">Durasi Penitipan</th>
                    <th class="px-4 py-2 border text-left">QR Berlaku Sampai</th>
                    <th class="px-4 py-2 border text-center">QR Code</th>
                    <th class="px-4 py-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lokers as $loker)
                @php
                    $activeSession = \App\Models\PenitipanSession::where('loker_id', $loker->id)
                        ->where('status', 'aktif')
                        ->first();
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-semibold">{{ $loker->kode_loker }}</td>
                    <td class="px-4 py-2">
                        {{ $activeSession && $activeSession->user ? $activeSession->user->name : '-' }}
                    </td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded text-white {{ $loker->status == 'terbuka' ? 'bg-green-600' : 'bg-gray-600' }}">
                            {{ ucfirst($loker->status) }}
                        </span>
                    </td>

                    <!--Durasi-->
                    <td class="px-4 py-2">
                        @if($activeSession)
                            <span class="countdown" 
                                data-start="{{ \Carbon\Carbon::parse($activeSession->start_time)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}">
                                -
                            </span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    <td class="px-4 py-2">
                        @if($loker->token_expired_at)
                            {{ \Carbon\Carbon::parse($loker->token_expired_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        @if($loker->qr_token)
                            <div class="flex justify-center">
                                <!-- {!! QrCode::size(175)->generate(url('/buka-loker?token='.$loker->qr_token)) !!} -->
                                {!! QrCode::size(175)->generate( route('lokers.open') . '?token=' . urlencode($loker->qr_token) ) !!}
                            </div>
                        @else
                            <span class="text-gray-500 flex justify-center">Belum ada</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-center">
    <div class="flex flex-col items-center gap-2">
        <form action="{{ route('admin.generateQR', $loker->id) }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 w-full">
                Generate QR
            </button>
        </form>

        @if($loker->status == 'tertutup')
        <form action="{{ route('admin.openLoker', $loker->id) }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 w-full">
                Buka
            </button>
        </form>
        @else
        <form action="{{ route('admin.forceClose', $loker->id) }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 w-full">
                Tutup
            </button>
        </form>
        @endif

        @if(!$activeSession)
        <form action="{{ route('admin.forceMulai', $loker->id) }}" method="POST" class="w-full">
            @csrf
            <button type="button" 
                class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 w-full mb-1 mulai-btn"
                data-id="{{ $loker->id }}">
                Mulai Penitipan
            </button>
        </form>
        @else
        <form action="{{ route('admin.forceAkhiri', $loker->id) }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="bg-purple-600 text-white px-3 py-1 rounded hover:bg-purple-700 w-full">
                Akhiri Penitipan
            </button>
        </form>
        @endif
                        <div class="flex gap-2 w-full justify-center">
                                <!-- Edit Loker -->
                                <button type="button" 
                                    class="bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-700 flex-1 edit-btn"
                                    data-id="{{ $loker->id }}"
                                    data-kode="{{ $loker->kode_loker }}">
                                    Edit
                                </button>

                                <!-- Hapus Loker -->
                                <form action="{{ route('admin.deleteLoker', $loker->id) }}" 
                                    method="POST" 
                                    class="delete-form flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 w-full">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!--Pilih User untuk Mulai Penitipan-->
<script>
document.querySelectorAll('.mulai-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        let lokerId = this.getAttribute('data-id');

        Swal.fire({
            title: 'Mulai Penitipan',
            html: `
                <select id="userSelect" class="swal2-input">
                    <option value="">-- Pilih User --</option>
                    @foreach(\App\Models\User::all() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            `,
            showCancelButton: true,
            confirmButtonText: 'Mulai',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                let userId = document.getElementById('userSelect').value;
                if (!userId) {
                    Swal.showValidationMessage('Pilih user terlebih dahulu!');
                    return false;
                }
                return userId;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let userId = result.value;

                // Buat form dan submit
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/force-mulai/${lokerId}`;
                form.innerHTML = `
                    @csrf
                    <input type="hidden" name="user_id" value="${userId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>

<!--Tambah Loker-->
<script>
document.getElementById('btnTambah').addEventListener('click', function() {
    Swal.fire({
        title: 'Tambah Loker',
        html:
            '<input id="kode_loker" class="swal2-input" placeholder="Kode Loker">' +
            '<select id="status" class="swal2-input">' +
                '<option value="tertutup">Tertutup</option>' +
                '<option value="terbuka">Terbuka</option>' +
            '</select>',
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            let kode = document.getElementById('kode_loker').value.trim();
            let status = document.getElementById('status').value;

            if (!kode) {
                Swal.showValidationMessage('Kode loker tidak boleh kosong');
                return false;
            }

            return { kode_loker: kode, status: status };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("{{ route('admin.storeLoker') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    kode_loker: result.value.kode_loker,
                    status: result.value.status
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Berhasil', 'Loker berhasil ditambahkan', 'success')
                        .then(() => {
                            location.reload();
                        });
                } else {
                    Swal.fire('Gagal', 'Terjadi kesalahan', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Error', 'Tidak dapat menghubungi server', 'error');
            });
        }
    });
});
</script>

<!--Hapus Loker-->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // hentikan submit

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data ini akan hilang selamanya!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(form)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error', 'Tidak dapat menghubungi server', 'error');
                    });
                }
            });
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            let id = this.getAttribute('data-id');
            let kodeAwal = this.getAttribute('data-kode');

            Swal.fire({
                title: 'Edit Loker',
                html:
                    `<input id="edit_kode" class="swal2-input" placeholder="Kode Loker" value="${kodeAwal}">` +
                    `<select id="edit_status" class="swal2-input">
                        <option value="tertutup">Tertutup</option>
                        <option value="terbuka">Terbuka</option>
                    </select>`,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    let kode = document.getElementById('edit_kode').value.trim();
                    let status = document.getElementById('edit_status').value;

                    if (!kode) {
                        Swal.showValidationMessage('Kode loker tidak boleh kosong');
                        return false;
                    }

                    return { kode_loker: kode, status: status };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/loker/${id}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            kode_loker: result.value.kode_loker,
                            status: result.value.status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil', 'Loker berhasil diperbarui', 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', data.message, 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error', 'Tidak dapat menghubungi server', 'error');
                    });
                }
            });
        });
    });
});
</script>

<!--Durasi Waktu-->
<script>
document.addEventListener("DOMContentLoaded", function () {
    function updateCountdowns() {
        document.querySelectorAll(".countdown").forEach(function (el) {
            let start = new Date(el.dataset.start).getTime();
            let now = new Date().getTime();
            let diff = now - start; // selisih ms

            if (diff < 0) {
                el.textContent = "-";
                return;
            }

            let hours = Math.floor((diff / (1000 * 60 * 60)));
            let minutes = Math.floor((diff / (1000 * 60)) % 60);
            let seconds = Math.floor((diff / 1000) % 60);

            el.textContent =
                String(hours).padStart(2, "0") + ":" +
                String(minutes).padStart(2, "0") + ":" +
                String(seconds).padStart(2, "0");
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>


@endsection
