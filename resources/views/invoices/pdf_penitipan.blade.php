<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Penitipan Loker</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 25px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 22px;
            color: #3498db;
            margin: 0;
        }
        .header small {
            font-size: 12px;
            color: #777;
        }
        .invoice-info {
            margin-bottom: 25px;
        }
        .invoice-info p {
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table thead {
            background-color: #3498db;
            color: #fff;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .total {
            text-align: right;
            font-weight: bold;
            padding-top: 10px;
            margin-top: 10px;
            border-top: 2px solid #3498db;
        }
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #888;
            border-top: 1px dashed #bbb;
            padding-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h1>Invoice Penitipan Loker</h1>
        <small>Looker.id</small>
    </div>

    <!-- Info Invoice -->
    <div class="invoice-info">
        <p><strong>No. Invoice:</strong> INV-{{ $session->id }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($session->end_time)->format('d-m-Y H:i') }}</p>
        <p><strong>Nama User:</strong> {{ $session->user->name }}</p>
        <p><strong>Loker:</strong> {{ $session->loker->kode_loker ?? 'N/A' }}</p>
    </div>

    <!-- Tabel -->
    <table>
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th>Durasi</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penitipan Loker</td>
                <td>{{ $session->durasi }}</td>
                <td>Rp {{ number_format($session->biaya, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Total -->
    <p class="total">Total: Rp {{ number_format($session->biaya, 0, ',', '.') }}</p>

    <!-- Footer -->
    <div class="footer">
        Terima kasih telah menggunakan layanan penitipan loker kami.<br>
        Sistem Loker Pintar - www.lokerpintar.com
    </div>

</div>

</body>
</html>
