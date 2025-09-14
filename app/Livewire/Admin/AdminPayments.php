<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class AdminPayments extends Component
{
    public $payments = [
        [
            'id' => '#PAY-001',
            'user' => 'john_doe',
            'amount' => '$49.99',
            'date' => 'Dec 20, 2023',
            'method' => ['icon' => 'cc-visa', 'text' => 'Visa •••• 4231'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-002',
            'user' => 'emma.white',
            'amount' => '$29.00',
            'date' => 'Jan 5, 2024',
            'method' => ['icon' => 'cc-mastercard', 'text' => 'MasterCard •••• 9012'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-003',
            'user' => 'mike_89',
            'amount' => '$99.95',
            'date' => 'Jan 15, 2024',
            'method' => ['icon' => 'cc-paypal', 'text' => 'PayPal • mike89@example.com'],
            'status' => 'pending',
        ],
        [
            'id' => '#PAY-004',
            'user' => 'lucy_king',
            'amount' => '$15.49',
            'date' => 'Feb 2, 2024',
            'method' => ['icon' => 'cc-visa', 'text' => 'Visa •••• 8844'],
            'status' => 'failed',
        ],
        [
            'id' => '#PAY-005',
            'user' => 'kevin_m',
            'amount' => '$120.00',
            'date' => 'Feb 22, 2024',
            'method' => ['icon' => 'cc-amex', 'text' => 'Amex •••• 3456'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-006',
            'user' => 'nancy_blue',
            'amount' => '$75.20',
            'date' => 'Mar 3, 2024',
            'method' => ['icon' => 'cc-mastercard', 'text' => 'MasterCard •••• 5555'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-007',
            'user' => 'alex.j',
            'amount' => '$42.00',
            'date' => 'Mar 17, 2024',
            'method' => ['icon' => 'cc-paypal', 'text' => 'PayPal • alex.j@example.com'],
            'status' => 'refunded',
        ],
        [
            'id' => '#PAY-008',
            'user' => 'sara_smith',
            'amount' => '$60.00',
            'date' => 'Apr 10, 2024',
            'method' => ['icon' => 'cc-visa', 'text' => 'Visa •••• 7771'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-009',
            'user' => 'george_t',
            'amount' => '$22.49',
            'date' => 'Apr 27, 2024',
            'method' => ['icon' => 'cc-mastercard', 'text' => 'MasterCard •••• 6183'],
            'status' => 'failed',
        ],
        [
            'id' => '#PAY-010',
            'user' => 'bella.k',
            'amount' => '$89.99',
            'date' => 'May 8, 2024',
            'method' => ['icon' => 'cc-amex', 'text' => 'Amex •••• 7643'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-006',
            'user' => 'nancy_blue',
            'amount' => '$75.20',
            'date' => 'Mar 3, 2024',
            'method' => ['icon' => 'cc-mastercard', 'text' => 'MasterCard •••• 5555'],
            'status' => 'paid',
        ],
        [
            'id' => '#PAY-007',
            'user' => 'alex.j',
            'amount' => '$42.00',
            'date' => 'Mar 17, 2024',
            'method' => ['icon' => 'cc-paypal', 'text' => 'PayPal • alex.j@example.com'],
            'status' => 'refunded',
        ],
        [
            'id' => '#PAY-008',
            'user' => 'sara_smith',
            'amount' => '$60.00',
            'date' => 'Apr 10, 2024',
            'method' => ['icon' => 'cc-visa', 'text' => 'Visa •••• 7771'],
            'status' => 'paid',
        ],
    ];

    public function render()
    {
        return view('livewire.admin.admin-payments')->layout('components.layouts.admin_app');
    }


    /* 
        => Other Functions
    */

    public function viewPayment($paymentId)
    {
        // Handle view action
        session()->flash('message', "Viewing payment details: $paymentId");
    }

    public function refundPayment($paymentId)
    {
        // Handle refund action
        session()->flash('message', "Refund processed for $paymentId");
    }

    public function deletePayment($index)
    {
        // Handle delete action
        unset($this->payments[$index]);
        $this->payments = array_values($this->payments);
        session()->flash('message', 'Payment record deleted');
    }

    public function exportToCSV()
    {
        // Export logic
        session()->flash('message', 'Payment data exported to CSV file');
    }
}
