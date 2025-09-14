@push('styles')
    <style>
        /* Reuse your existing table styles */
        .table-container {
            overflow: hidden;
            border-radius: 8px;
            max-width: 100%;
            overflow-x: auto;
        }

        .custom-table {
            background-color: #1a2238;
            color: #e2e8f0;
            margin-bottom: 0;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 700px;
        }

        .custom-table thead {
            background-color: rgba(27, 27, 27, 0.3);
        }

        .custom-table thead th {
            border-bottom: 2px solid #2d3748;
            padding: 15px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .custom-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #2d3748;
            vertical-align: middle;
            color: #e2e8f0;
        }

        .custom-table tbody tr:last-child td {
            border-bottom: none;
        }

        .custom-table tbody tr:hover {
            background-color: #22304a;
        }

        .badge-category {
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-support {
            background-color: #0d6efd;
            color: white;
        }

        .badge-vip {
            background-color: #fdaf30;
            color: #0c1427;
        }

        .badge-copyright {
            background-color: #dc3545;
            color: white;
        }

        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
        }
    </style>

    <style>
        .btn-view {
            background-color: #0d6efd;
            color: white;
        }

        .btn-view:hover {
            background-color: #0b5ed7;
        }
    </style>

@endpush

<div>
    <!-- Tickets Table -->
    <div class="card">
        <div class="card-body">
            <h3 class="text-white mb-4">📩 Benutzer Tickets</h3>
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Betreff</th>
                            <th>Kategorie</th>
                            <th>Nachricht</th>
                            <th>Datum</th>
                            <th>Aktionen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->id }}</td>
                                <td>{{ $ticket->name }}</td>
                                <td>{{ $ticket->email }}</td>

                                {{-- <td>
                                    <a href="mailto:{{ $ticket->email }}">{{ $ticket->email }}</a>
                                </td> --}}

                                <td>{{ $ticket->subject }}</td>
                                <td>
                                    @if($ticket->category == 'Support')
                                        <span class="badge-category badge-support">Support</span>
                                    @elseif($ticket->category == 'VIP')
                                        <span class="badge-category badge-vip">VIP</span>
                                    @else
                                        <span class="badge-category badge-copyright">Copyright</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($ticket->message, 40) }}</td>
                                <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <button class="btn-action btn-delete" wire:click="deleteTicket({{ $ticket->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <button class="btn-action btn-view" wire:click="viewTicket({{ $ticket->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Keine Tickets gefunden</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-container mt-4">
                {{ $tickets->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

   @if($showModal && $selectedTicket)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.6);">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="
                background-color: #0f0f0f;
                border: 2px solid #d4a73f;
                border-radius: 16px;
                color: #fff;
            ">
                <div class="modal-header">
                    <h5 class="modal-title text-white">🎫 Ticket Details</h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <p><strong>Name:</strong> {{ $selectedTicket->name }}</p>
                    <p><strong>Email:</strong> {{ $selectedTicket->email }}</p>
                    <p><strong>Subject:</strong> {{ $selectedTicket->subject }}</p>
                    <p><strong>Category:</strong> {{ $selectedTicket->category }}</p>
                    <p><strong>Message:</strong> {{ $selectedTicket->message }}</p>
                    <p><strong>Date:</strong> {{ $selectedTicket->created_at->format('d.m.Y H:i') }}</p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning fw-bold" wire:click="closeModal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif


</div>