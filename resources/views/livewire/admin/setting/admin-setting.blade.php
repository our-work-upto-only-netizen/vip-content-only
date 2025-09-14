<div>
    <div class="card" style="background-color:#0f0f0f; border:1px solid #333; border-radius:15px;">
        <div class="card-body" style="padding:2rem;">

            @if (session()->has('success'))
                <div class="alert alert-success"
                    style="background-color:#1a3a1a; border-color:#2e7d32; color:#b5e8b5; border-radius:8px;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Admin Settings Form -->
            <div
                style="background-color:#1a1a1a; border-radius:12px; padding:1.5rem; margin-bottom:2rem; border:1px solid #333;">
                <h5
                    style="color:#d4a73f; font-weight:600; margin-bottom:1.5rem; font-family:'Poppins',sans-serif; letter-spacing:0.5px;">
                    <i class="fas fa-cogs me-2"></i>Admin Settings
                </h5>

                <form wire:submit.prevent="update" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Name</label>
                            <input type="text" wire:model.defer="name" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Email</label>
                            <input type="email" wire:model.defer="email" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Phone -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Phone</label>
                            <input type="text" wire:model.defer="phone" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Address -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Address</label>
                            <input type="text" wire:model.defer="address" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Image Upload -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Profile Image</label>
                            <input type="file" wire:model="image" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @if ($currentImage)
                                <div class="mt-2">
                                    <img src="{{ Storage::url($currentImage) }}" alt="Profile Image" width="100"
                                        class="rounded">
                                </div>
                            @endif
                            @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <hr style="border-color:#444;">

                    <h5 style="color:#d4a73f;">Storj API Settings</h5>

                    <div class="row">
                        <!-- Storj Public Key -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Storj Public Key</label>
                            <input type="text" wire:model.defer="storj_public_key" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('storj_public_key') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Storj Secret Key -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color:#ccc;">Storj Secret Key</label>
                            <input type="text" wire:model.defer="storj_secret_key" class="form-control"
                                style="background:#1a1a1a; border:1px solid #333; color:#fff;">
                            @error('storj_secret_key') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <button class="btn"
                        style="background:#d4a73f; color:#000; font-weight:600; padding:10px 20px; border-radius:8px; width:100%;">
                        <i class="fas fa-save me-2"></i>Update Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>