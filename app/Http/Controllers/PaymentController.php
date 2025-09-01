<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Payment;
// use App\Services\MidtransService;
// use Illuminate\Support\Str;

// class PaymentController extends Controller
// {
//     protected $midtrans;

//     public function __construct(MidtransService $midtrans)
//     {
//         $this->midtrans = $midtrans;
//     }

//     /**
//      * Buat Payment Link Midtrans & redirect user
//      */
//     public function create(Request $request)
//     {
//         $orderId = 'ORDER-' . Str::uuid(); 
//         $amount  = $request->amount;     

//         $customer = [
//             'name'  => auth()->user()->name,
//             'email' => auth()->user()->email,
//         ];

//         // Simpan payment ke DB
//         $payment = Payment::create([
//             'order_id' => $orderId,
//             'amount'   => $amount,
//             'status'   => 'pending',
//             'user_id'  => auth()->id(),
//         ]);

//         // Panggil Midtrans API
//         $response = $this->midtrans->createPaymentLink($orderId, $amount, $customer);

//         if (isset($response['payment_url'])) {
//             return redirect($response['payment_url']);
//         }

//         return back()->with('error', 'Gagal membuat payment link');
//     }

//     /**
//      * Halaman setelah user selesai (sukses/pending/error)
//      */
//     public function finish(Request $request)
//     {
//         $orderId = $request->query('order_id');
//         $payment = Payment::where('order_id', $orderId)->first();

//         if (!$payment) {
//             return view('payment.result', [
//                 'title' => 'Transaksi tidak ditemukan',
//                 'message' => 'Order ID tidak valid.',
//                 'status' => 'error'
//             ]);
//         }

//         return view('payment.result', [
//             'title'   => 'Status Pembayaran',
//             'message' => 'Order: ' . $orderId,
//             'status'  => $payment->status,
//             'payment' => $payment,
//         ]);
//     }

//     /**
//      * Callback dari Midtrans (server → server)
//      */
//     public function callback(Request $request)
//     {
//         $serverKey = config('services.midtrans.server_key');

//         $signatureKey = $request->input('signature_key');
//         $orderId      = $request->input('order_id');
//         $statusCode   = $request->input('status_code');
//         $grossAmount  = $request->input('gross_amount');

//         // Validasi signature
//         $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
//         if ($signatureKey !== $expectedSignature) {
//             return response()->json(['message' => 'Invalid signature'], 403);
//         }

//         $transactionStatus = $request->input('transaction_status');
//         $fraudStatus       = $request->input('fraud_status');

//         $payment = Payment::where('order_id', $orderId)->first();
//         if (!$payment) {
//             return response()->json(['message' => 'Payment not found'], 404);
//         }

//         // Mapping status
//         $newStatus = $payment->status;
//         if ($transactionStatus == 'capture') {
//             if ($fraudStatus == 'challenge') {
//                 $newStatus = 'challenge';
//             } else if ($fraudStatus == 'accept') {
//                 $newStatus = 'settlement';
//             }
//         } else if ($transactionStatus == 'settlement') {
//             $newStatus = 'settlement';
//         } else if ($transactionStatus == 'pending') {
//             $newStatus = 'pending';
//         } else if (in_array($transactionStatus, ['deny','expire','cancel'])) {
//             $newStatus = 'failure';
//         } else if (in_array($transactionStatus, ['refund','partial_refund'])) {
//             $newStatus = 'refund';
//         }

//         $payment->update(['status' => $newStatus]);

//         return response()->json(['message' => 'OK']);
//     }

//     public function error(Request $request)
//     {
//         $orderId = $request->query('order_id');
//         $payment = Payment::where('order_id', $orderId)->first();

//         return view('payment.result', [
//             'title'   => 'Pembayaran Gagal',
//             'message' => 'Transaksi gagal atau dibatalkan.',
//             'status'  => 'failure',
//             'payment' => $payment,
//         ]);
//     }

// }

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenitipanSession;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    // Dipanggil Midtrans kalau transaksi sukses
    public function finish(Request $request)
    {
        $orderId = $request->query('order_id');

        $payment = \App\Models\Payment::with('penitipanSession.user')->where('order_id', $orderId)->first();

        if (!$payment) {
            return view('invoices.penitipan', [
                'title' => 'Transaksi tidak ditemukan',
                'message' => 'Order ID tidak valid.',
                'status' => 'error'
            ]);
        }

        // Ambil session & user
        $session = $payment->penitipanSession;
        $user = $session ? $session->user : null;

        return view('invoices.penitipan', [
            'title'   => 'Status Pembayaran',
            'message' => 'Order: ' . $orderId,
            'status'  => $payment->status,
            'payment' => $payment,
            'session' => $session,
            'user'    => $user,
        ]);
    }


    // Dipanggil Midtrans kalau transaksi gagal / cancel
    public function error(Request $request)
    {
        return view('payment.error');
    }

    // Callback dari Midtrans (server-to-server)
    public function callback(Request $request)
    {
        \Log::info('Midtrans Callback: ', $request->all());

        $orderId = $request->order_id ?? null;
        $transactionStatus = $request->transaction_status ?? null;
        $fraudStatus = $request->fraud_status ?? null;

        if (!$orderId) {
            return response()->json(['success' => false, 'message' => 'order_id missing'], 400);
        }

        $payment = \App\Models\Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Payment not found'], 404);
        }

        // Mapping status
        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $payment->status = 'paid';
            }
        } else if ($transactionStatus == 'settlement') {
            $payment->status = 'paid';
        } else if ($transactionStatus == 'pending') {
            $payment->status = 'pending';
        } else if ($transactionStatus == 'deny' || $transactionStatus == 'cancel' || $transactionStatus == 'expire') {
            $payment->status = 'failed';
        }

        $payment->save();

        return response()->json(['success' => true]);
    }

    public function handleNotification(Request $request)
{
    $notif = new \Midtrans\Notification();

    $transaction = $notif->transaction_status;
    $type = $notif->payment_type;
    $orderId = $notif->order_id;
    $fraud = $notif->fraud_status;

    $payment = Payment::where('order_id', $orderId)->first();

    if ($transaction == 'capture') {
        if ($fraud == 'challenge') {
            $payment->status = 'challenge';
        } else {
            $payment->status = 'success';
        }
    } else if ($transaction == 'settlement') {
        $payment->status = 'success';
    } else if ($transaction == 'pending') {
        $payment->status = 'pending';
    } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
        $payment->status = 'failed';
    }

    $payment->save();
}


}

