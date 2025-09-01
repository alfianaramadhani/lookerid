<?php

namespace App\Http\Controllers;

use App\Models\Loker;
use Illuminate\Support\Str;
use App\Models\PenitipanSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RiwayatPenitipan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Http; 
use Midtrans\Snap;
use Midtrans\Config;


class LokerController extends Controller
{
    // ✅ Helper umum untuk assign loker ke user TANPA memulai sesi penitipan
    private function assignLokerToUser($userId, $method, $lokerId = null)
    {
        try {
            DB::beginTransaction();

            if ($lokerId) {
                $loker = Loker::lockForUpdate()->find($lokerId);
            } else {
                $loker = Loker::whereNull('user_id')
                    ->where('status', 'tertutup')
                    ->lockForUpdate()
                    ->first();
            }

            if (!$loker) {
                DB::rollBack();
                return [false, 'Tidak ada loker tersedia.'];
            }

            // Cek jika sedang dipakai user lain
            if ($loker->usage_status === 'in_use' && $loker->user_id !== $userId) {
                DB::rollBack();
                return [false, 'Loker sedang digunakan oleh pengguna lain.'];
            }

            // Assign ke user, buka loker, tapi BELUM memulai sesi penitipan
            $loker->user_id = $userId;
            $loker->status = 'terbuka';
            $loker->save();

            DB::commit();
            return [true, $loker];

        } catch (\Throwable $e) {
            DB::rollBack();
            return [false, 'Terjadi kesalahan server.'];
        }
    }

    // ✅ Tampilkan daftar loker dan sesi aktif
    public function index()
    {
        $lokers = Loker::where('user_id', Auth::id())->get();

        // Hanya ambil sesi yang benar-benar aktif
        $sessions = PenitipanSession::where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->whereNull('end_time')
            ->get();

        return view('user.lokers', compact('lokers', 'sessions'));
    }

    // ✅ Buka loker via QR terenkripsi
    public function openLoker(Request $request)
    {
        $token = $request->query('token');
        if (!$token) {
            return redirect()->route('user.lokers')->with('error', 'Token tidak ditemukan.');
        }

        // 1) Pastikan token benar-benar token milik aplikasi (bisa didekripsi)
        try {
            // kita tidak butuh isi/plaintext-nya; cukup memastikan token sah
            Crypt::decryptString($token);
        } catch (DecryptException $e) {
            return redirect()->route('user.lokers')->with('error', 'Token QR tidak sah.');
        }

        // 2) Ambil loker dengan token sama
        $loker = Loker::where('qr_token', $token)->first();
        if (!$loker) {
            return redirect()->route('user.lokers')->with('error', 'QR Code tidak valid.');
        }

        // 3) Cek kadaluwarsa
        if (!$loker->token_expired_at || now()->greaterThan($loker->token_expired_at)) {
            return redirect()->route('user.lokers')->with('error', 'QR Code sudah kedaluwarsa.');
        }

        // 4) Assign loker ke user & buka
        [$success, $result] = $this->assignLokerToUser(Auth::id(), 'qr', $loker->id);
        if (!$success) {
            return redirect()->route('user.lokers')->with('error', $result);
        }

        // 5) (Rekomendasi) Jadikan token single-use: hapus setelah dipakai
        $loker->update([
            'qr_token'         => null,
            'token_expired_at' => null,
        ]);

        return redirect()->route('user.lokers')->with('success', 'Loker berhasil dibuka via QR.');
    }

    // ✅ Buka loker via wajah
    public function bukaLokerDenganWajah(Request $request)
    {
        $user = Auth::user();

        $existing = Loker::where('user_id', $user->id)
            ->where('status', 'terbuka')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Anda sudah membuka loker.',
                'loker' => $existing
            ]);
        }

        [$success, $result] = $this->assignLokerToUser($user->id, 'face');

        if (!$success) {
            return response()->json(['success' => false, 'message' => $result], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Loker berhasil dibuka via verifikasi wajah.',
            'loker' => $result
        ]);
    }

    // ✅ Mulai Penitipan (di sini baru set usage_status = in_use dan buat sesi)
    public function mulaiPenitipan($id)
    {
        $loker = Loker::find($id);

        if (!$loker) {
            return back()->with('error', 'Loker tidak ditemukan.');
        }

        if ($loker->usage_status === 'in_use') {
            return back()->with('error', 'Sesi penitipan sudah dimulai.');
        }

        // Update loker jadi in_use dan tertutup
        $loker->usage_status = 'in_use';
        $loker->status = 'tertutup';
        $loker->save();

        // Buat sesi penitipan baru
        PenitipanSession::create([
            'user_id' => Auth::id(),
            'loker_id' => $loker->id,
            'start_time' => now(),
            'status' => 'aktif',
            'open_method' => 'manual'
        ]);

        return back()->with('success', 'Sesi penitipan dimulai. Loker telah dikunci.');
    }

    private function issueQrToken(\App\Models\Loker $loker, int $ttlHours = 24): string
    {
        $tokenPlain = Str::random(32);
        $tokenEncrypted = Crypt::encryptString($tokenPlain);

        $loker->qr_token = $tokenEncrypted;
        $loker->token_expired_at = now()->addHours($ttlHours);
        $loker->save();

        return $tokenEncrypted;
    }

    private function createMidtransTransaction($orderId, $amount, $customerName, $customerEmail)
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $customerName,
                'email' => $customerEmail,
            ],
        ];

        return \Midtrans\Snap::createTransaction($params);
    }

    //ini bisa 
    public function akhiriPenitipan($id)
    {
        $session = PenitipanSession::where(function ($q) use ($id) {
                $q->where('id', $id)
                ->orWhere('loker_id', $id);
            })
            ->where('user_id', \Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (!$session) {
            return back()->with('error', 'Sesi penitipan tidak ditemukan.');
        }

        $loker = Loker::find($session->loker_id);
        if (!$loker) {
            return back()->with('error', 'Loker tidak ditemukan.');
        }

        // Hitung durasi
        $endTime = now();
        $startTime = \Carbon\Carbon::parse($session->start_time);
        $durasiDetik = $startTime->diffInSeconds($endTime);

        $jam   = floor($durasiDetik / 3600);
        $menit = floor(($durasiDetik % 3600) / 60);
        $detik = $durasiDetik % 60;
        $durasiFormatted = "{$jam} jam {$menit} menit {$detik} detik";
        $durasiJam = ceil($durasiDetik / 3600);

        // Hitung biaya
        if ($durasiJam <= 2) {
            $biaya = 2000;
        } elseif ($durasiJam < 10) {
            $biaya = 2000 + (($durasiJam - 2) * 1000);
        } elseif ($durasiJam <= 24) {
            $biaya = 80000;
        } else {
            $hariEkstra = ceil(($durasiJam - 24) / 24);
            $biaya = 80000 + ($hariEkstra * 10000);
        }

        // Generate token QR baru
        $this->issueQrToken($loker, 24);

        // Simpan perubahan & buat payment pending
        $payment = null;
        \DB::transaction(function () use ($session, $loker, $endTime, $durasiDetik, $durasiFormatted, $biaya, &$payment) {
            $session->update([
                'end_time'          => $endTime,
                'durasi'            => $durasiDetik,
                'durasi_formatted'  => $durasiFormatted,
                'biaya'             => $biaya,
                'status'            => 'selesai'
            ]);

            $loker->update([
                'status'       => 'tertutup',
                'user_id'      => null,
                'usage_status' => 'available'
            ]);

            \App\Models\RiwayatPenitipan::create([
                'user_id'   => \Auth::id(),
                'loker_id'  => $loker->id,
                'start_time'=> $session->start_time,
                'end_time'  => $endTime,
                'durasi'    => $durasiFormatted,
                'biaya'     => $biaya
            ]);

            $payment = \App\Models\Payment::create([
                'penitipan_session_id' => $session->id,
                'amount'               => $biaya,
                'status'               => 'pending'
            ]);
        });

        // === Midtrans Payment Link ===
        $orderId = 'ORDER-' . $payment->id;

        $midtrans = new \App\Services\MidtransService();
        $customer = [
            'name'  => \Auth::user()->name,
            'email' => \Auth::user()->email,
        ];

        $response = $midtrans->createPaymentLink($orderId, $biaya, $customer);

        // Logging response untuk debug
        \Log::info('Midtrans Payment Link Response', $response);

        if (!isset($response['payment_url'])) {
            return back()->with('error', 'Gagal membuat Payment Link. Cek server key atau konfigurasi Midtrans.');
        }

        // Simpan order_id & payment link ke DB
        $payment->update([
            'order_id'    => $orderId,
            'payment_url' => $response['payment_url'],
        ]);


        // Generate PDF invoice
        $session->refresh();
        $session->load('payment');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.pdf_penitipan', ['session' => $session]);
        $fileName = 'invoice_' . $session->id . '.pdf';
        $pdfPath = storage_path('app/public/invoices/' . $fileName);
        if (!file_exists(dirname($pdfPath))) {
            mkdir(dirname($pdfPath), 0755, true);
        }
        $pdf->save($pdfPath);
        $session->update(['invoice_path' => 'storage/invoices/' . $fileName]);

        // Redirect langsung ke halaman pembayaran Midtrans
       return redirect()->away($response['payment_url']);
    }

    // public function akhiriPenitipan($id)
    // {
    //     $session = PenitipanSession::where(function ($q) use ($id) {
    //             $q->where('id', $id)
    //             ->orWhere('loker_id', $id);
    //         })
    //         ->where('user_id', \Auth::id())
    //         ->where('status', 'aktif')
    //         ->first();

    //     if (!$session) {
    //         return back()->with('error', 'Sesi penitipan tidak ditemukan.');
    //     }

    //     $loker = Loker::find($session->loker_id);
    //     if (!$loker) {
    //         return back()->with('error', 'Loker tidak ditemukan.');
    //     }

    //     // Hitung durasi
    //     $endTime = now();
    //     $startTime = \Carbon\Carbon::parse($session->start_time);
    //     $durasiDetik = $startTime->diffInSeconds($endTime);

    //     $jam   = floor($durasiDetik / 3600);
    //     $menit = floor(($durasiDetik % 3600) / 60);
    //     $detik = $durasiDetik % 60;
    //     $durasiFormatted = "{$jam} jam {$menit} menit {$detik} detik";
    //     $durasiJam = ceil($durasiDetik / 3600);

    //     // Hitung biaya
    //     if ($durasiJam <= 2) {
    //         $biaya = 2000;
    //     } elseif ($durasiJam < 10) {
    //         $biaya = 2000 + (($durasiJam - 2) * 1000);
    //     } elseif ($durasiJam <= 24) {
    //         $biaya = 80000;
    //     } else {
    //         $hariEkstra = ceil(($durasiJam - 24) / 24);
    //         $biaya = 80000 + ($hariEkstra * 10000);
    //     }

    //     // Update session & loker
    //     \DB::transaction(function () use ($session, $loker, $endTime, $durasiDetik, $durasiFormatted, $biaya) {
    //         $session->update([
    //             'end_time'         => $endTime,
    //             'durasi'           => $durasiDetik,
    //             'durasi_formatted' => $durasiFormatted,
    //             'biaya'            => $biaya,
    //             'status'           => 'selesai'
    //         ]);

    //         $loker->update([
    //             'status'       => 'tertutup',
    //             'user_id'      => null,
    //             'usage_status' => 'available'
    //         ]);

    //         // Buat payment pending
    //         \App\Models\Payment::create([
    //             'penitipan_session_id' => $session->id,
    //             'amount'               => $biaya,
    //             'status'               => 'pending'
    //         ]);
    //     });

    //     // Redirect ke halaman checkout
    //     return redirect()->route('payment.create', $session->id);
    // }


    // ✅ Halaman tambahan
    public function scanView()
    {
        return view('user.scan-qr');
    }

    public function scanWajah()
    {
        return view('user.scan-wajah');
    }

    public function daftar()
    {
        return view('user.daftar-wajah');
    }

    public function simpanWajah(Request $request)
    {
        $request->validate([
            'descriptor' => 'required|array'
        ]);

        $user = Auth::user();
        $path = storage_path("app/wajah/{$user->id}.json");
        file_put_contents($path, json_encode($request->descriptor));

        return response()->json(['message' => 'Wajah berhasil disimpan!']);
    }

    public function verifikasiWajah()
    {
        $user = auth()->user();
        $faceDescriptor = $user->faceDescriptor;

        if (!$faceDescriptor) {
            return redirect()->route('user.daftar.wajah')->with('warning', 'Silakan daftarkan wajah Anda terlebih dahulu.');
        }

        return view('user.verifikasi-wajah');
    }

    public function show($id)
    {
        $session = PenitipanSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($session->start_time && $session->end_time) {
            $start = Carbon::parse($session->start_time);
            $end   = Carbon::parse($session->end_time);
            $durasiDetik = $end->diffInSeconds($start);

            $jam   = floor($durasiDetik / 3600);
            $menit = floor(($durasiDetik % 3600) / 60);
            $detik = $durasiDetik % 60;

            $session->durasi = "{$jam} jam {$menit} menit {$detik} detik";
        } else {
            $session->durasi = '-';
        }

        return view('invoices.penitipan', compact('session'));
    }

    public function download($id)
    {
        $session = PenitipanSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($session->start_time && $session->end_time) {
            $start = Carbon::parse($session->start_time);
            $end   = Carbon::parse($session->end_time);
            $durasiDetik = $end->diffInSeconds($start);

            $jam   = floor($durasiDetik / 3600);
            $menit = floor(($durasiDetik % 3600) / 60);
            $detik = $durasiDetik % 60;

            $session->durasi = "{$jam} jam {$menit} menit {$detik} detik";
        } else {
            $session->durasi = '-';
        }

        $pdf = Pdf::loadView('invoices.pdf_penitipan', compact('session'));
        return $pdf->download('invoice_' . $session->id . '.pdf');
    }


    public function riwayat()
    {
        $riwayat = RiwayatPenitipan::where('riwayat_penitipan.user_id', Auth::id())
            ->join('penitipan_sessions', function($join) {
                $join->on('penitipan_sessions.loker_id', '=', 'riwayat_penitipan.loker_id')
                    ->on('penitipan_sessions.start_time', '=', 'riwayat_penitipan.start_time');
            })
            ->select('riwayat_penitipan.*', 'penitipan_sessions.id as session_id')
            ->orderBy('riwayat_penitipan.end_time', 'desc')
            ->get();

        return view('user.riwayat', compact('riwayat'));
    }

    //Hapus Riwayat Pemesanan
    public function destroy($id)
    {
        $riwayat = RiwayatPenitipan::findOrFail($id);
        $riwayat->delete();

        return redirect()->back()->with('success', 'Riwayat berhasil dihapus.');
    }

}

