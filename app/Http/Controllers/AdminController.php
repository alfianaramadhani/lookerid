<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loker;
use App\Models\PenitipanSession;
use App\Models\RiwayatPenitipan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $lokers = Loker::all();
        return view('admin.dashboard', compact('lokers'));
    }

    public function index()
    {
        $lokers = \App\Models\Loker::with(['currentSession' => function ($query) {
            $query->latest('start_time')->first();
        }])->get();

        return view('admin.lokers', compact('lokers'));
    }

    private function issueQrToken(Loker $loker, int $ttlHours = 24): string
    {
        $tokenPlain = Str::random(32);
        $tokenEncrypted = Crypt::encryptString($tokenPlain);

        $loker->qr_token = $tokenEncrypted;
        $loker->token_expired_at = now()->addHours($ttlHours);
       //$loker->save();

        return $tokenEncrypted;
    }

    public function generateQR($id)
    {
        $loker = Loker::findOrFail($id);
        $tokenEncrypted = $this->issueQrToken($loker);

        return back()->with([
            'success' => 'QR Code terenkripsi berhasil dibuat. Berlaku 24 jam.',
            'qr_token' => $tokenEncrypted,
        ]);
    }

    public function openLoker($id)
    {
        $loker = Loker::findOrFail($id);
        $loker->status = 'terbuka';
        $loker->save();

        return back()->with('success', "Loker {$loker->kode_loker} berhasil dibuka!");
    }

    public function forceClose($id)
    {
        $loker = Loker::find($id);
        if (!$loker) return back()->with('error', 'Loker tidak ditemukan.');

        $loker->status = 'tertutup';
        $loker->qr_token = null;
        $loker->token_expired_at = null;
        $loker->save();

        return back()->with('success', 'Loker berhasil ditutup oleh admin.');
    }

    public function forceMulai(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $loker = Loker::findOrFail($id);

        //update loker
        $loker->usage_status = 'in_use';
        $loker->status = 'tertutup';
        $loker->save();

        PenitipanSession::create([
            'user_id'   => $request->user_id,
            'loker_id'  => $loker->id,
            'start_time'=> now(),
            'status'    => 'aktif'
        ]);

        return back()->with('success', 'Sesi penitipan dimulai oleh Admin');
    }


    private function hitungBiaya($durasiMenit)
    {
        $durasiJam = ceil($durasiMenit / 60);

        if ($durasiJam <= 2) {
            return 2000;
        } elseif ($durasiJam <= 10) {
            return 2000 + (($durasiJam - 2) * 1000);
        } elseif ($durasiJam <= 24) {
            return 80000;
        } else {
            $hari = ceil($durasiJam / 24);
            return 80000 + (($hari - 1) * 10000);
        }
    }

    public function forceAkhiri($id)
    {
        $session = PenitipanSession::where('loker_id', $id)
            ->where('status', 'aktif')
            ->first();

        if (!$session) {
            return back()->with('error', 'Tidak ada sesi aktif untuk loker ini.');
        }

        $loker = Loker::find($id);

        $endTime = Carbon::now();
        $startTime = Carbon::parse($session->start_time);

        // Hitung durasi dalam format jam, menit, detik
        $diff = $startTime->diff($endTime);
        $durasiMenit = ($diff->h * 60) + $diff->i;
        $durasiFormatted = $diff->h . ' jam ' . $diff->i . ' menit ' . $diff->s . ' detik';

        // Hitung biaya
        $biaya = $this->hitungBiaya($durasiMenit);

        $session->update([
            'end_time' => $endTime,
            'durasi' => $durasiMenit,
            'biaya' => $biaya,
            'status' => 'selesai'
        ]);

        // **Generate QR Code baru otomatis**
        $this->issueQrToken($loker);
        
        $loker->refresh();

        // Reset loker
        $loker->status = 'tertutup';
        $loker->usage_status = 'available';
        $loker->user_id = null;
        $loker->save();

        //simpan riwayat penitipan
        RiwayatPenitipan::create([
            'user_id'   => $session->user_id,  // pakai user_id dari session
            'loker_id'  => $loker->id,
            'start_time'=> $session->start_time,
            'end_time'  => $endTime,
            'durasi'    => $durasiFormatted,   // string atau detik, sesuai kebutuhan
            'biaya'     => $biaya
        ]);

        return back()->with('success', "Sesi diakhiri oleh admin. Durasi: {$durasiFormatted}, Biaya: Rp " . number_format($biaya, 0, ',', '.') . ". QR Code baru sudah digenerate.");
    }

    //tambah loker
    public function storeLoker(Request $request)
    {
        $request->validate([
            'kode_loker' => 'required|unique:lokers,kode_loker',
            'status' => 'required'
        ]);

        $loker = new Loker();
        $loker->kode_loker = $request->kode_loker;
        $loker->status = $request->status;
        $loker->qr_token = null;
        $loker->token_expired_at = null;
        $loker->save();

        return response()->json(['success' => true]);
    }

    //hapus loker
    public function destroy($id)
    {
        $loker = Loker::find($id);
        if (!$loker) {
            return response()->json([
                'success' => false,
                'message' => 'Loker tidak ditemukan'
            ], 404);
        }

        $loker->delete();
        return response()->json([
            'success' => true,
            'message' => 'Loker berhasil dihapus'
        ]);
    }

    //update loker 
    public function update(Request $request, $id)
    {
        $loker = Loker::find($id);
        if (!$loker) {
            return response()->json(['success' => false, 'message' => 'Loker tidak ditemukan']);
        }

        $loker->kode_loker = $request->kode_loker;
        $loker->status = $request->status;
        $loker->save();

        return response()->json(['success' => true, 'message' => 'Loker berhasil diperbarui']);
    }

    public function riwayatPenitipan(Request $request)
    {
        $query = PenitipanSession::with(['user', 'loker']);

        if ($request->filled('filter_name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->filter_name . '%');
            });
        }

        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        }

        if ($request->filled('filter_start_date')) {
            $query->whereDate('start_time', '>=', $request->filter_start_date);
        }

        if ($request->filled('filter_end_date')) {
            $query->whereDate('start_time', '<=', $request->filter_end_date);
        }

        $riwayats = $query->orderBy('start_time', 'desc')->paginate(20);

        return view('admin.riwayat_penitipan', compact('riwayats'));
    }


    //hapus riwayat
    public function destroyRiwayat($id)
    {
        $riwayat = PenitipanSession::find($id);

        if (!$riwayat) {
            return redirect()->back()->with('error', 'Riwayat tidak ditemukan.');
        }

        $riwayat->delete();

        return redirect()->back()->with('success', 'Riwayat penitipan berhasil dihapus.');
    }

    //daftar user
    public function users()
    {
        // Contoh filter hanya user dengan role 'user'
        $users = User::where('role', 'user')->orderBy('name')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateuser(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$id",
            // kalau role tidak diedit via popup, bisa dihilangkan validasi role di sini
        ]);

        $user = User::findOrFail($id);
        $user->update($validated);

        // Balikkan response JSON karena dipanggil via AJAX
        return response()->json(['success' => true]);
    }

    public function destroyuser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }



}