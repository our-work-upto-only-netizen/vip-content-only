<?php

namespace App\Http\Controllers\PaymentGateways;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NowPaymentGatewayController extends Controller
{
    public function handle(Request $request)
    {
        $paymentStatus = $request->payment_status;
        $orderId = $request->NP_id;

        $plan = request('plan');
        $npId = request('NP_id');
        if ($npId) {

            $curl = curl_init();
            $url = 'https://api-sandbox.nowpayments.io/v1/payment/' . $npId;
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'x-api-key: FMBR5K6-67SM1Z6-N989ZJS-P1SG7Z9'
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $response = json_decode($response);
            if ($response->payment_status === 'finished') {
                $user = User::where('email', Auth::user()->email)->first();
                if ($user) {
                    // $user->is_paid = 1;
                    // $user->balance += $response->price_amount;
                    // $user->vip_plan = $plan ?? 'none';
                    $user->save();

                    $transaction = new Transaction();
                    $transaction->user_id = $user->id;
                    $transaction->amount = $response->price_amount;
                    $transaction->charge = 0;
                    $transaction->trx_type = '+';
                    $transaction->details = 'Deposit Amount';
                    $transaction->remark = 'deposit_amount';
                    $transaction->trx = getTrx();
                    $transaction->post_balance = $user->balance;
                    $transaction->save();
                }
            }
        }
        return redirect()->route('user.dashboard');
    }
}
