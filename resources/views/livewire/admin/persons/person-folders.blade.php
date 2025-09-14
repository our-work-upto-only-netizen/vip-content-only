<div>
    <div class="card" style="
        background-color: #0f0f0f;
        border: 1px solid #333;
        border-radius: 15px;
        overflow: hidden;
    ">
        <div class="card-body" style="padding: 2rem;">
            @if (session()->has('success'))
                <div class="alert alert-success" style="
                                                        background-color: #1a3a1a;
                                                        border-color: #2e7d32;
                                                        color: #b5e8b5;
                                                        border-radius: 8px;
                                                    ">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Person Folder Form -->
            <div style="
                background-color: #1a1a1a;
                border-radius: 12px;
                padding: 1.5rem;
                margin-bottom: 2rem;
                border: 1px solid #333;
            ">
                <h5 style="
                    color: #d4a73f;
                    font-weight: 600;
                    margin-bottom: 1.5rem;
                    font-family: 'Poppins', sans-serif;
                    letter-spacing: 0.5px;
                ">
                    <i class="fas fa-folder-plus me-2"></i>Create New Person Folder
                </h5>

                <form wire:submit.prevent="save">
                    <div class="mb-3">
                        <label class="form-label" style="color: #ccc; font-weight: 500;">Person Folder Name</label>
                        <input type="text" wire:model="name" class="form-control" style="
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
        ">
                        @error('name')
                            <small class="text-danger" style="font-size: 0.85rem;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4" x-data="{ progress: 0 }" x-on:livewire-upload-start="progress = 0"
                        x-on:livewire-upload-progress="progress = $event.detail.progress"
                        x-on:livewire-upload-finish="progress = 100" x-on:livewire-upload-error="progress = 0">

                        <label class="form-label" style="color: #ccc; font-weight: 500;">Profile Image</label>
                        <input type="file" wire:model="image" class="form-control" style="
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
        ">

                        {{-- Upload progress bar --}}
                        <div class="mt-2" x-show="progress > 0">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-warning" role="progressbar"
                                    x-bind:style="`width: ${progress}%;`" x-text="progress + '%'">
                                </div>
                            </div>
                        </div>

                        @error('image')
                            <small class="text-danger" style="font-size: 0.85rem;">{{ $message }}</small>
                        @enderror
                    </div>

                    <button class="btn" style="
            background-color: #d4a73f;
            color: #000;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s;
        " wire:loading.attr="disabled" wire:target="image,save" x-bind:disabled="progress < 100">
                        <i class="fas fa-plus-circle me-2"></i>
                        <span wire:loading.remove wire:target="save">Add Person Folder</span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </button>
                </form>



            </div>

            <!-- List All Person Folders -->
            <div style="
                background-color: #1a1a1a;
                border-radius: 12px;
                padding: 1.5rem;
                border: 1px solid #333;
            ">
                <h5 style="
                    color: #d4a73f;
                    font-weight: 600;
                    margin-bottom: 1.5rem;
                    font-family: 'Poppins', sans-serif;
                    letter-spacing: 0.5px;
                ">
                    <i class="fas fa-folder-open me-2"></i>All Person Folders
                </h5>

                <style>
                    .table-dark-custom {
                        --bs-table-bg: #000;
                        --bs-table-color: #fff;
                        --bs-table-border-color: #333;
                    }
                </style>
                <div class="table-responsive">
                    <table class="table table-dark-custom" style="
        color: #fff;
        background-color: #000 !important;
        border-color: #333;
        margin-bottom: 0;
    ">
                        <thead style="
            background-color: #222 !important;
            border-bottom: 2px solid #d4a73f;
        ">
                            <tr>
                                <th style="padding: 12px 15px; font-weight: 600;">ID</th>
                                <th style="padding: 12px 15px; font-weight: 600;">Person Name</th>
                                <th style="padding: 12px 15px; font-weight: 600;">Image</th>
                                <th style="padding: 12px 15px; font-weight: 600; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($personFolders as $folder)
                                <tr style="border-color: #333;">
                                    <td style="padding: 15px; vertical-align: middle;">{{ $loop->iteration }}</td>
                                    <!-- Person Name + Image Upload (Editable) -->
                                    <td style="padding: 15px; vertical-align: middle;">
                                        @if($editId === $folder->id)
                                            <input type="text" class="form-control mb-1" wire:model.defer="editName" style="
                                                                                                                background-color: #1a1a1a ;
                                                                                                                border: 1px solid #333;
                                                                                                                color: #fff;
                                                                                                                padding: 8px 12px;
                                                                                                                width: 100%;
                                                                                                                max-width: 200px;
                                                                                                            ">
                                            @error('editName') <small class="text-danger"
                                            style="font-size: 0.85rem;">{{ $message }}</small> @enderror
                                        @else
                                            <span style="font-weight: 500;">{{ $folder->name }}</span>
                                        @endif
                                    </td>
                                    <!-- Show current image + upload new if editing -->
                                    <td style="padding: 15px; vertical-align: middle;">
                                        @if($editId === $folder->id)
                                            <input type="file" wire:model="editImage" class="form-control mb-2" style="
                                                                                                                background-color: #1a1a1a;
                                                                                                                border: 1px solid #333;
                                                                                                                color: #fff;
                                                                                                                padding: 8px 12px;
                                                                                                                width: 100%;
                                                                                                                max-width: 200px;
                                                                                                            ">
                                            @error('editImage')
                                                <small class="text-danger d-block"
                                                    style="font-size: 0.85rem;">{{ $message }}</small>
                                            @enderror

                                            @if($folder->image)
                                                <div class="d-inline-block position-relative">
                                                    <img src="{{ asset('storage/' . $folder->image) }}"
                                                        class="img-thumbnail rounded-circle shadow-sm"
                                                        style="
                                                                                                                                                                width: 50px; 
                                                                                                                                                                height: 50px; 
                                                                                                                                                                object-fit: cover;
                                                                                                                                                                border: 2px solid #d4a73f;
                                                                                                                                                            ">
                                                </div>
                                            @endif
                                        @else
                                            @if($folder->image)
                                                <div class="d-inline-block position-relative">
                                                    <img src="{{ asset('storage/' . $folder->image) }}"
                                                        class="img-thumbnail rounded-circle shadow-sm"
                                                        style="
                                                                                                                                                        width: 50px; 
                                                                                                                                                        height: 50px; 
                                                                                                                                                        object-fit: cover;
                                                                                                                                                        border: 2px solid #d4a73f;
                                                                                                                                                    ">
                                                </div>
                                            @else
                                                <span class="text-muted fst-italic">No Image</span>
                                            @endif
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td style="padding: 15px; vertical-align: middle;">
                                        <div class="d-flex flex-wrap justify-content-center gap-2">
                                            @if($editId === $folder->id)
                                                <button class="btn btn-sm" wire:click="update({{ $folder->id }})" style="
                                                                                                                    background-color: #d4a73f;
                                                                                                                    color: #000;
                                                                                                                    font-weight: 500;
                                                                                                                    padding: 5px 10px;
                                                                                                                    border-radius: 6px;
                                                                                                                    white-space: nowrap;
                                                                                                                    min-width: 70px;
                                                                                                                ">
                                                    <i class="fas fa-save me-1"></i><span class="d-none d-sm-inline">Save</span>
                                                </button>
                                                <button class="btn btn-sm" wire:click="cancelEdit" style="
                                                                                                                    background-color: transparent;
                                                                                                                    border: 1px solid #666;
                                                                                                                    color: #ccc;
                                                                                                                    font-weight: 500;
                                                                                                                    padding: 5px 10px;
                                                                                                                    border-radius: 6px;
                                                                                                                    white-space: nowrap;
                                                                                                                    min-width: 70px;
                                                                                                                ">
                                                    <i class="fas fa-times me-1"></i><span
                                                        class="d-none d-sm-inline">Cancel</span>
                                                </button>
                                            @else
                                                <!-- View Button -->
                                                <a href="{{ route('admin.person-folders.manage', ['person_folder_id' => $folder->id]) }}"
                                                    class="btn btn-sm" style="
                                                                                                                        background-color: transparent;
                                                                                                                        border: 1px solid #666;
                                                                                                                        color: #d4a73f;
                                                                                                                        font-weight: 500;
                                                                                                                        padding: 5px 10px;
                                                                                                                        border-radius: 6px;
                                                                                                                        white-space: nowrap;
                                                                                                                        min-width: 70px;
                                                                                                                   ">
                                                    <i class="fas fa-eye me-1"></i><span class="d-none d-sm-inline">View</span>
                                                </a>

                                                <!-- Edit Button -->
                                                <button class="btn btn-sm"
                                                    wire:click="startEdit({{ $folder->id }}, '{{ $folder->name }}')" style="
                                                                                                                        background-color: transparent;
                                                                                                                        border: 1px solid #666;
                                                                                                                        color: #d4a73f;
                                                                                                                        font-weight: 500;
                                                                                                                        padding: 5px 10px;
                                                                                                                        border-radius: 6px;
                                                                                                                        white-space: nowrap;
                                                                                                                        min-width: 70px;
                                                                                                                    ">
                                                    <i class="fas fa-edit me-1"></i><span class="d-none d-sm-inline">Edit</span>
                                                </button>

                                                <!-- Delete Button -->
                                                <button class="btn btn-sm"
                                                    wire:click.prevent="confirmDelete({{ $folder->id }})" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal" style="
                                                                                                                        background-color: transparent;
                                                                                                                        border: 1px solid #666;
                                                                                                                        color: #ff6b6b;
                                                                                                                        font-weight: 500;
                                                                                                                        padding: 5px 10px;
                                                                                                                        border-radius: 6px;
                                                                                                                        white-space: nowrap;
                                                                                                                        min-width: 70px;
                                                                                                                    ">
                                                    <i class="fas fa-trash-alt me-1"></i><span
                                                        class="d-none d-sm-inline">Delete</span>
                                                </button> 
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 20px; text-align: center; color: #999;">
                                        <i class="fas fa-folder-open me-2"></i>No person folders found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Folder Modal (same as your example) -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="
                background-color: #0f0f0f;
                border: 2px solid #d4a73f;
                border-radius: 20px;
                padding: 30px;
                text-align: center;
                color: #fff;
                max-width: 400px;
                margin: auto;
            ">
                <!-- Logo + Title -->
                <div>
                    <img src="{{ asset('assets/img/custom/logo.png') }}" alt="Logo" style="height: 40px;">
                    <h4
                        style="margin: 10px 0 5px; font-weight: 700; letter-spacing: 1px; font-family: 'Poppins', sans-serif; text-transform: uppercase;">
                        WORLD <span style="color: #fff;">SKANDI</span>
                    </h4>
                    <span style="color: #d4a73f; font-size: 14px; letter-spacing: 1px;">VIP</span>
                </div>

                <!-- Trash Icon -->
                <div class="my-3" style="font-size: 3rem;">🗑️</div>

                <!-- Title -->
                <h5 style="font-weight: bold; letter-spacing: 1px;">DELETE FOLDER</h5>

                <!-- Message -->
                <p class="mb-4"
                    style="font-size: 16px; line-height: 1.6; font-family: 'Poppins', sans-serif; color: #ccc;">
                    Are you sure you want to delete this folder? This action <strong>cannot</strong> be undone.
                </p>

                <!-- Buttons -->
                <div class="d-grid gap-2 mb-3">
                    <button wire:click="deleteFolder" type="button" class="btn" style="
                        background-color: #d4a73f;
                        color: #000;
                        font-weight: bold;
                        padding: 12px;
                        border-radius: 8px;
                    ">
                        YES, DELETE FOLDER
                    </button>
                    <button type="button" class="btn" data-bs-dismiss="modal" style="
                        background-color: transparent;
                        border: 1px solid #999;
                        color: #ccc;
                        font-weight: 500;
                        padding: 12px;
                        border-radius: 8px;
                    ">
                        CANCEL
                    </button>
                </div>

                <p style="font-size: 12px; color: #999;">
                    By deleting, you confirm that this action is final and cannot be reversed.
                </p>
            </div>
        </div>
    </div>
</div>