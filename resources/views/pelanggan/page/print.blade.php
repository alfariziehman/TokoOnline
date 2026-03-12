<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Struk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }
        .struk-container {
            width: 300px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h3 {
            margin: 0;
        }
        .content {
            margin-bottom: 20px;
        }
        .content table {
            width: 100%;
            border-collapse: collapse;
        }
        .content table th, .content table td {
            text-align: left;
            padding: 5px 0;
        }
        .content table th {
            width: 50%;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
        }
        .footer small {
            display: block;
            margin-top: 10px;
            color: #777;
        }
        @media print {
            .struk-container {
                box-shadow: none;
                background-color: #fff;
            }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <div class="header">
            <h3>Toko Pakaian Online</h3>
            <p>Alamat: Jl. Mawar No. 123, Bogor</p>
            <p>Telp: 0812-3456-7890</p>
        </div>
        <div class="content">
            <table>
                <tr>
                    <th>No. Transaksi</th>
                    <td>{{ $codeTransaksi }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ now()->format('d-m-Y H:i:s') }}</td>
                </tr>
                <tr>
                    <th>Nama Penerima</th>
                    <td>{{ $namaPenerima }}</td>
                </tr>
                <tr>
                    <th>Alamat Penerima</th>
                    <td>{{ $alamatPenerima }}</td>
                </tr>
                <tr>
                    <th>Ekspedisi</th>
                    <td>{{ ucfirst($ekspedisi) }}</td>
                </tr>
            </table>
            <hr>
            <table>
                <tr>
                    <th>Total Belanja</th>
                    <td>Rp {{ number_format($detailBelanja, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Diskon</th>
                    <td>Rp {{ number_format($discount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>PPn</th>
                    <td>Rp {{ number_format($PPn, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Ongkir</th>
                    <td>Rp {{ number_format($ongkir, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Total Bayar</th>
                    <td><strong>Rp {{ number_format($dibayarkan, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
            <hr>
            <p>Jumlah Barang: {{ $jumlahBarang }}</p>
            <p>Total Quantity: {{ $totalQty }}</p>
        </div>
        <div class="footer">
            <p>Terima kasih atas pembelian Anda!</p>
            <small>Struk ini dicetak secara otomatis.</small>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>
</html>
