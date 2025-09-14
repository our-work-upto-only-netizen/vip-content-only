<?php

namespace App\Livewire\Admin\Analytics;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use Livewire\Component;
use Carbon\Carbon;
class PlatformAnalytics extends Component
{

    public $videos;
    public $lastFiveMonths = [];
    public $count = [
        'videos' => '',
        'total_users' => '',
        'paid_users',
        'this_month_revenue'
    ];

    public $chartLabels = [];
    public $chartData = [];

    public function mount()
    {
        $this->count['videos'] = Video::all()->count();
        // users
        $this->count['total_users'] = User::where('is_admin', 0)->count();
        $this->count['paid_users'] = User::where('is_admin', 0)->where('is_paid', 1)->count();
        $this->count['unpaid_users'] = User::where('is_admin', 0)->where('is_paid', 0)->count();
        // package
        $this->count['starter_package_users'] = User::where('vip_plan', 'starter')->count();
        $this->count['premium_package_users'] = User::whereIn('vip_plan', ['premium', 'platinum'])->count();

        $this->count['this_month_revenue'] = Transaction::where('trx_type', '+')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        // dd($this->count['this_month_revenue']);


        // 
        $months = collect(range(0, 4))->map(function ($i) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Transaction::where('trx_type', '+')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('amount');

            return [
                'month' => $date->format('M Y'),
                'revenue' => $revenue,
            ];
        })->reverse();

        $this->chartLabels = $months->pluck('month')->toArray();
        $this->chartData = $months->pluck('revenue')->toArray();

    }


    public function render()
    {
        return view('livewire.admin.analytics.platform-analytics')->layout('components.layouts.admin_app');
    }
}
