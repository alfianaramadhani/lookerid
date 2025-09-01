<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Selesai</title>
</head>
<body>
    <h1></h1>Pembayaran Berhasil!</h1>
    <p>Terima kasih, transaksi Anda sudah tercatat.</p>

    @if(isset($status['order_id']))
        <p>Order ID: {{ $status['order_id'] }}</p>
    @endif
    @if(isset($status['status_code']))
        <p>Status Code: {{ $status['status_code'] }}</p>
    @endif
    @if(isset($status['transaction_status']))
        <p>Status Transaksi: {{ $status['transaction_status'] }}</p>
    @endif
</body>
</html>
