<div>
    <!-- Stats Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <i class="fas fa-dollar-sign"></i>
            <h3>$24,560</h3>
            <p>{{ __('Total Revenue') }}</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3>186</h3>
            <p>{{ __('Successful Payments') }}</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3>24</h3>
            <p>{{ __('Pending Payments') }}</p>
        </div>
        <div class="stat-card">
            <i class="fas fa-sync-alt"></i>
            <h3>12</h3>
            <p>{{ __('Refunded Payments') }}</p>
        </div>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <h4>{{ __('Payment Transactions') }}</h4>
        <div class="page-header-actions">
            <button class="export-btn" wire:click="exportToCSV">
                <i class="fas fa-file-export"></i> {{ __('Export to CSV') }}
            </button>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Payment Method') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $index => $payment)
                        <tr>
                            <td>{{ $payment['id'] }}</td>
                            <td>{{ $payment['user'] }}</td>
                            <td>{{ $payment['amount'] }}</td>
                            <td>{{ $payment['date'] }}</td>
                            <td class="payment-method">
                                <span class="payment-icon">
                                    <i class="fab fa-{{ $payment['method']['icon'] }}"></i>
                                </span>
                                {{ __($payment['method']['text']) }}
                            </td>
                            <td>
                                @if($payment['status'] === 'paid')
                                    <span class="paid-badge">{{ __('Paid') }}</span>
                                @elseif($payment['status'] === 'pending')
                                    <span class="pending-badge">{{ __('Pending') }}</span>
                                @elseif($payment['status'] === 'failed')
                                    <span class="failed-badge">{{ __('Failed') }}</span>
                                @else
                                    <span class="refunded-badge">{{ __('Refunded') }}</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn-action btn-view" 
                                    wire:click="viewPayment('{{ $payment['id'] }}')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                @if(in_array($payment['status'], ['paid', 'pending']))
                                <button class="btn-action btn-refund" 
                                    wire:click="refundPayment('{{ $payment['id'] }}')">
                                    <i class="fas fa-undo"></i>
                                </button>
                                @endif
                                
                                @if(in_array($payment['status'], ['failed', 'refunded']))
                                <button class="btn-action btn-delete" 
                                    wire:click="deletePayment({{ $index }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                <nav aria-label="{{ __('Payments pagination') }}">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">{{ __('Previous') }}</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">{{ __('Next') }}</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>


@push('styles')
<style>
    /* Payment Page Specific Styles */
    .payment-method {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .payment-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        background-color: var(--hover-bg);
    }

    /* Tables */
    .table-container {
        overflow: hidden;
        border-radius: 8px;
        max-width: 100%;
        overflow-x: auto;
    }

    .custom-table {
        background-color: var(--card-bg);
        color: var(--text-primary);
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 800px;
    }

    .custom-table thead {
        background-color: rgba(27, 27, 27, 0.3);
    }

    .custom-table thead th {
        border-bottom: 2px solid var(--border-color);
        padding: 15px;
        font-weight: 600;
        color: var(--text-primary);
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .custom-table tbody td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        color: var(--text-primary);
    }

    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }

    .custom-table tbody tr:hover {
        background-color: var(--hover-bg);
    }
</style>
@endpush

@push('scripts')
    
@endpush