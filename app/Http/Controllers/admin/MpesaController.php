<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Savannabits\Daraja\Daraja;
use App\Models\MpesaTransaction;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function pay(Request $req)
    {
        $phone  = $req->input('phone');     // e.g. "2547..."
        $amount = $req->input('amount');    // number

        $shortcode = env('MPESA_SHORTCODE');
        $passkey   = env('MPESA_PASSKEY');
        $callback  = env('MPESA_CALLBACK_URL');  // must be public (ngrok / real domain)

        $accountRef = 'ORDER_'.time();
        $transactionDesc = 'Order payment';

        $daraja = Daraja::getInstance()
            ->setCredentials(
                env('MPESA_CONSUMER_KEY'),
                env('MPESA_CONSUMER_SECRET'),
                env('MPESA_ENV', 'sandbox')
            );

        $resp = $daraja->STKPushSimulation(
            $shortcode,
            $passkey,
            'CustomerPayBillOnline',
            $amount,
            $phone,
            $shortcode,
            $phone,
            $callback,
            $accountRef,
            $transactionDesc,
            'Payment for order'
        );

        // get CheckoutRequestID
        $checkoutId = $resp->CheckoutRequestID ?? null;

        if ($checkoutId) {
            // store in DB as pending
            MpesaTransaction::create([
                'checkout_request_id' => $checkoutId,
                'phone'  => $phone,
                'amount' => $amount,
                'status' => 'PENDING',
            ]);
        }

        return response()->json($resp);
    }

    public function callback(Request $req)
    {
        $data = Daraja::getInstance()->getDataFromCallback();
        Log::info('M‑Pesa callback:', (array)$data);

        $checkoutId = $data->Body->stkCallback->CheckoutRequestID ?? null;
        $resultCode = $data->Body->stkCallback->ResultCode ?? null;
        $receipt   = $data->Body->stkCallback->CallbackMetadata->Item[1]->Value ?? null;

        $tx = MpesaTransaction::where('checkout_request_id', $checkoutId)->first();
        if ($tx) {
            if ($resultCode == 0) {
                $tx->status = 'SUCCESS';
                $tx->receipt = $receipt;
            } else {
                $tx->status = 'FAILED';
            }
            $tx->save();
        }

        return Daraja::getInstance()->finishTransaction(true);
    }

    public function status($checkoutId)
    {
        $tx = MpesaTransaction::where('checkout_request_id', $checkoutId)->first();
        if (!$tx) {
            return response()->json(['status' => 'UNKNOWN']);
        }
        return response()->json([
            'status'  => $tx->status,
            'receipt' => $tx->receipt,
            'amount'  => $tx->amount,
        ]);
    }
}
