@push('styles')
    <style>
        /* Users Table */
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
            min-width: 600px;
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

        /* Badges */
        .active-badge {
            background-color: #10b981;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .inactive-badge {
            background-color: #6c757d;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Action buttons */
        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-edit {
            background-color: #0d6efd;
            color: white;
        }

        .btn-edit:hover {
            background-color: #0b5ed7;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
        }

        /* Page header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .add-user-btn {
            background-color: #fdaf30;
            color: #0c1427;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .add-user-btn:hover {
            background-color: #e69c1f;
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .add-user-btn {
                margin-top: 15px;
            }
        }
    </style>
@endpush
<div>
    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Username') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Status') }}</th>
                            {{-- <th>{{ __('Role') }}</th> --}}
                            <th>{{ __('Joined') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->is_paid == '1')
                                        <span class="active-badge">{{ __('Paid') }}</span>
                                    @else
                                        <span class="inactive-badge">{{ __('General User') }}</span>
                                    @endif
                                </td>
                                {{-- <td>{{ $user->role }}</td> --}}
                                <td>{{ $user->created_at }}</td>
                                <td>
                                    <button class="btn-action btn-edit" wire:click="editUser({{ $user->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-delete" wire:click="deleteUser({{ $user->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-container mt-4">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Create New User') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Username') }}</label>
                            <input type="text" class="form-control" placeholder="{{ __('Enter username') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Email') }}</label>
                            <input type="email" class="form-control" placeholder="{{ __('Enter email') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Password') }}</label>
                            <input type="password" class="form-control" placeholder="{{ __('Enter password') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('Role') }}</label>
                            <select class="form-select">
                                <option>{{ __('Member') }}</option>
                                <option>{{ __('VIP') }}</option>
                                <option>{{ __('Admin') }}</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="button" class="btn add-user-btn">{{ __('Create User') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            // Handle create user modal
            const createUserModal = new bootstrap.Modal('#createUserModal');

            Livewire.on('open-create-user-modal', () => {
                createUserModal.show();
            });

            // Close modal when user is created
            document.querySelector('.add-user-btn').addEventListener('click', function () {
                createUserModal.hide();
                alert('User creation would be implemented here!');
            });
        });
    </script>
@endpush