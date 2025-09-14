<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Settings;
use Illuminate\Support\Facades\Schema;

class DynamicStorageConfigServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Only run if table exists (prevents issues during migrations)
        if (Schema::hasTable('settings')) {
            $settings = Settings::first();

            // dd($settings);

            if ($settings) {
                config([
                    'filesystems.disks.storj.key'      => $settings->storj_public_key,
                    'filesystems.disks.storj.secret'   => $settings->storj_secret_key,
                    'filesystems.disks.storj.region'   => 'us-east-1',
                    'filesystems.disks.storj.bucket'   => 'vip-content',
                    'filesystems.disks.storj.endpoint' => 'https://gateway.storjshare.io',
                ]);
            }
        }
    }

    public function register(): void
    {
        //
    }
}
