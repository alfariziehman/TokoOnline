<?php

namespace App\Http\Controllers;

use App\Models\transaksi;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' or $request->transaction_status == 'settlement') {
                $order_id_parts = explode('-', $request->order_id);
                $original_order_id = $order_id_parts[0]; // Ambil ID transaksi asli

                $order = transaksi::where('code_transaksi', $original_order_id)->first();
                if ($order) {
                    $order->status = 'Paid'; // Atau sesuaikan dengan kolom status di database Anda
                    $order->save();
                }
            }
        }
    }
}
