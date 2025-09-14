@push('styles')
    <style>
        /* Dashboard Specific Styles */
        .stat-card {
            text-align: center;
            padding: 20px 15px;
        }

        .stat-card i {
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-weight: 700;
            margin: 10px 0;
            color: #ffffff;
        }

        .stat-card p {
            color: #94a3b8;
            margin: 0;
            font-size: 0.9rem;
        }

        /* Chart */
        .chart-container {
            height: 400px;
            position: relative;
            width: 100%;
        }

        /* Badges */
        .vip-badge {
            background-color: #10b981;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Dashboard Tables */
        .dashboard-table-container {
            overflow: hidden;
            border-radius: 8px;
            max-width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            background-color: #1a2238;
            color: #e2e8f0;
            margin-bottom: 0;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 100%;
        }

        .dashboard-table thead {
            background-color: rgba(27, 27, 27, 0.3);
        }

        .dashboard-table thead th {
            border-bottom: 2px solid #2d3748;
            padding: 15px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .dashboard-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #2d3748;
            vertical-align: middle;
            color: #e2e8f0;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dashboard-table tbody tr:hover {
            background-color: #22304a;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stat-card h3 {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .stat-card {
                padding: 15px 10px;
            }

            .stat-card h3 {
                font-size: 1.3rem;
            }

            .dashboard-table thead th,
            .dashboard-table tbody td {
                padding: 10px;
                font-size: 0.8rem;
            }
        }
    </style>
@endpush
<!-- Main Content -->
<div>
    <!-- Top Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-video"></i>
                <h3>{{ $count['videos'] ?? '' }}</h3>
                <p>{{ __('Total Videos') }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-heart"></i>
                <h3>{{$count['total_users'] ?? '0'}}</h3>
                <p>{{ __('Total Users') }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-heart"></i>
                <h3>{{$count['paid_users'] ?? '0'}}</h3>
                <p>{{ __('Paid Users') }}</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-heart"></i>
                <h3>{{$count['unpaid_users'] ?? '0'}}</h3>
                <p>{{ __('UnPaid Users') }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-dollar-sign"></i>
                <h3>{{ number_format($count['this_month_revenue'], 2) }}</h3>
                <p>{{ __('Revenue for ' . now()->format('F')) }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-user"></i> {{-- Starter Subscribers --}}
                <h3>{{ $count['starter_package_users'] }}</h3>
                <p>{{ __('Starter Package Subscribers') }}</p>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card stat-card">
                <i class="fas fa-users"></i> {{-- Premium Subscribers --}}
                <h3>{{ $count['premium_package_users'] }}</h3>
                <p>{{ __('Premium Package Subscribers') }}</p>
            </div>
        </div>
    </div>


    <!-- Charts & Latest Members -->
    <style>
        @media (max-width: 992px) {
            .custom-hidden-row {
                display: none;
            }
        }
    </style>

    <div class="row mb-4 custom-hidden-row">
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ __('Revenue Overview') }}</h5>
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            const ctx = document.getElementById('revenueChart').getContext('2d');

            const revenueChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Revenue',
                        data: @json($chartData),
                        borderColor: '#fdaf30',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(253, 175, 48, 0.1)',
                        pointBackgroundColor: '#fdaf30',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1a2238',
                            titleColor: '#e2e8f0',
                            bodyColor: '#94a3b8',
                            borderColor: '#2d3748',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: 'rgba(45, 55, 72, 0.5)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                callback: function (value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });

            window.addEventListener('resize', () => {
                revenueChart.update();
            });
        });
    </script>
@endpush