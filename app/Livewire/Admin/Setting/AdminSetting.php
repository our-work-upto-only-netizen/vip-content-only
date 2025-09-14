<?php

namespace App\Livewire\Admin\Setting;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use App\Models\Settings;
use Illuminate\Support\Facades\Auth;

class AdminSetting extends Component
{
    use WithFileUploads;

    public $userId;

    public $name;
    public $email;
    public $phone;
    public $address;
    public $image;
    public $currentImage;

    // NEW FIELDS for Storj API keys
    public $storj_public_key;
    public $storj_secret_key;

    public function mount()
    {
        $user = User::find(Auth::id()) ?? User::first();

        if ($user) {
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->address = $user->address;
            $this->currentImage = $user->image ?? null;
        }

        // Load existing settings
        $settings = Settings::first();

        if ($settings) {
            $this->storj_public_key = $settings->storj_public_key;
            $this->storj_secret_key = $settings->storj_secret_key;
        }
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'storj_public_key' => 'required|string',
            'storj_secret_key' => 'required|string',
        ]);

        $user = User::findOrFail($this->userId);

        // Handle image upload
        if ($this->image) {
            $path = $this->image->store('admin-images', 'public');
            $user->image = $path;
            $this->currentImage = $path;
        }

        $user->name = $this->name;
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->address = $this->address;
        $user->save();

        // Store Storj API keys in settings table
        $settings =  Settings::first();
        $settings->storj_public_key = $this->storj_public_key;
        $settings->storj_secret_key = $this->storj_secret_key;
        $settings->save();

        session()->flash('success', 'Admin Settingss updated successfully!');
    }

    public function render()
    {
        return view('livewire.admin.setting.admin-setting')
            ->layout('components.layouts.admin_app');
    }
}
