<?php

// namespace App\Http\Controllers;

// use App\Models\PenitipanSession;
// use Illuminate\Support\Facades\Auth;
// use Barryvdh\DomPDF\Facade\Pdf;

// class InvoiceController extends Controller
// {
//     // Menampilkan invoice di browser
//     public function show($id)
//     {
//         $session = PenitipanSession::where('id', $id)
//             ->where('user_id', Auth::id())
//             ->firstOrFail();

//         // Hitung durasi
//         if ($session->start_time && $session->end_time) {
//             $start = \Carbon\Carbon::parse($session->start_time);
//             $end   = \Carbon\Carbon::parse($session->end_time);
//             $session->durasi = $start->diff($end)->format('%H:%I:%S');
//         } else {
//             $session->durasi = '-';
//         }

//         return view('invoices.penitipan', compact('session'));
//     }

//     // Mendownload invoice sebagai PDF
//     public function download($id)
//     {
//         $session = PenitipanSession::where('id', $id)
//             ->where('user_id', Auth::id())
//             ->firstOrFail();

//         $pdf = Pdf::loadView('invoices.penitipan', compact('session'));
//         return $pdf->download('invoice_' . $session->id . '.pdf');
//     }
 
// }

namespace App\Http\Controllers;

use App\Models\PenitipanSession;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon; // ← tambahkan ini

// class InvoiceController extends Controller
// {
//     // Menampilkan invoice di browser
//     public function show($id)
//     {
//         $session = PenitipanSession::where('id', $id)
//             ->where('user_id', Auth::id())
//             ->firstOrFail();

//         // Hitung durasi (string format)
//         if ($session->start_time && $session->end_time) {
//             $start = \Carbon\Carbon::parse($session->start_time);
//             $end   = \Carbon\Carbon::parse($session->end_time);
//             $session->durasi = $start->diff($end)->format('%H:%I:%S');
//         } else {
//             $session->durasi = '-';
//         }

//         return view('invoices.penitipan', compact('session'));
//     }

//     // Mendownload invoice sebagai PDF
//     public function download($id)
//     {
//         $session = PenitipanSession::where('id', $id)
//             ->where('user_id', Auth::id())
//             ->firstOrFail();

//         // Hitung durasi dalam detik untuk gmdate()
//         if ($session->start_time && $session->end_time) {
//             $start = \Carbon\Carbon::parse($session->start_time);
//             $end   = \Carbon\Carbon::parse($session->end_time);
//             $session->durasi_detik = $end->diffInSeconds($start);
//         } else {
//             $session->durasi_detik = 0;
//         }

//         $pdf = Pdf::loadView('invoices.pdf_penitipan', compact('session'))
//                   ->setPaper('A4', 'portrait');

//         return $pdf->download('invoice_' . $session->id . '.pdf');
//     }
// }

class InvoiceController extends Controller
{
    // Fungsi helper untuk menghitung durasi
    private function hitungDurasi($startTime, $endTime)
    {
        if (!$startTime || !$endTime) {
            return '-';
        }

        $start = Carbon::parse($startTime);
        $end   = Carbon::parse($endTime);

        $durasiDetik = $start->diffInSeconds($end); // urutannya benar: start → end

        $jam   = floor($durasiDetik / 3600);
        $menit = floor(($durasiDetik % 3600) / 60);
        $detik = $durasiDetik % 60;

        return "{$jam} jam {$menit} menit {$detik} detik";
    }

    // Tampilkan invoice di web
    public function show($id)
    {
        $session = PenitipanSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $session->durasi = $this->hitungDurasi($session->start_time, $session->end_time);

        return view('invoices.penitipan', compact('session'));
    }

    // Download invoice dalam PDF
    public function download($id)
    {
        $session = PenitipanSession::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $session->durasi = $this->hitungDurasi($session->start_time, $session->end_time);

        $pdf = Pdf::loadView('invoices.pdf_penitipan', compact('session'));
        return $pdf->download('invoice_' . $session->id . '.pdf');
    }
}


