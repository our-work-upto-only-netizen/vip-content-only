<?php

namespace App\Livewire\User\Payments;
use Livewire\Component;
use App\Models\Transaction;

class PaymentHistory extends Component
{
    public function render()
    {
            $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(25);
        return view('livewire.user.payments.payment-history',
        ['transactions' => $transactions])->layout('components.layouts.user_app');
    }
}
