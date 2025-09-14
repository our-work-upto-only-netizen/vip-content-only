<?php

namespace App\Livewire\Frontend;

use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\VisitorLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class FrontendHome extends Component
{
    public function purchasePlan($plan)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('frontend.auth.login');
        }
        $priceMap = [
            'starter' => ['amount' => 50, 'duration' => '1 Month', 'plan' => 'starter'],
            'premium' => ['amount' => 100, 'duration' => 'platinum', 'plan' => 'platinum'],
        ];

        if (!isset($priceMap[$plan])) {
            session()->flash('error', 'Invalid plan selected.');
            return redirect()->back();
        }

        $selectedPlan = $priceMap[$plan];

        $orderId = strtoupper(uniqid('VIP-'));
        $response = Http::withHeaders([
            'x-api-key' => env('NOWPAYMENTS_API_KEY_SANDBOX'),
            'Content-Type' => 'application/json',
        ])->post('https://api-sandbox.nowpayments.io/v1/invoice', [
            'price_amount' => $selectedPlan['amount'],
            'price_currency' => 'eur',
            'order_id' => $orderId,
            'order_description' => $selectedPlan['duration'] . ' VIP Plan for user: ' . $user->email,
            'success_url' => route('frontend.nowpayments.callback') . '?plan=' . $selectedPlan['plan'],
            'cancel_url' => route('frontend.home'),
        ]);


        if ($response->successful()) {
            $payment = $response->json();
            return redirect($payment['invoice_url']);
        } else {
            session()->flash('error', 'Payment gateway error.');
            return redirect()->back();
        }
    }

    public function render()
    {
        $ip = request()->ip(); // or use $request->ip()

        // For localhost testing, use real IP like 8.8.8.8
        if ($ip === '127.0.0.1' || $ip === '::1') {
            $ip = '8.8.8.8'; // Google DNS as placeholder
        }

        // Call free IP geolocation API (no API key needed for limited usage)
        $location = json_decode(file_get_contents("http://ip-api.com/json/{$ip}"), true);

        // Log visitor
        VisitorLog::create([
            'ip'         => $ip,
            'country'    => $location['country'] ?? null,
            'city'       => $location['city'] ?? null,
            'region'     => $location['regionName'] ?? null,
            'timezone'   => $location['timezone'] ?? null,
            'latitude'   => $location['lat'] ?? null,
            'longitude'  => $location['lon'] ?? null,
            'user_agent' => request()->userAgent(),
            'referrer'   => request()->headers->get('referer'),
        ]);
        return view('livewire.frontend.frontend-home');
    }
}
