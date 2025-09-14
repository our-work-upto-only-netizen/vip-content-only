@push('styles')
    <style>
        /* Custom styles that complement Bootstrap */
        .video-card {
            transition: all 0.3s ease;
            border: none;
            background-color: #1e293b;
            overflow: hidden;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .video-thumbnail {
            position: relative;
            height: 200px;
            overflow: hidden;
            background-color: #000;
        }

        .video-thumbnail img {
            transition: transform 0.3s ease;
        }

        .video-thumbnail:hover img {
            transform: scale(1.05);
            opacity: 0.8;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background-color: rgba(253, 175, 48, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .play-button:hover {
            transform: translate(-50%, -50%) scale(1.1);
            background-color: rgba(253, 175, 48, 1);
        }

        .play-button i {
            color: white;
            font-size: 24px;
            margin-left: 5px;
        }

        /* Custom dropdown styling */
        .video-actions .dropdown-toggle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #334155;
            border: none;
            color: #94a3b8;
        }

        .video-actions .dropdown-toggle:hover {
            background-color: #475569;
            color: white;
        }

        .video-actions .dropdown-menu {
            background-color: #1e293b;
            border: 1px solid #334155;
        }

        .video-actions .dropdown-item {
            color: #e2e8f0;
        }

        .video-actions .dropdown-item:hover {
            background-color: #fdaf30;
            color: #0f172a;
        }

        /* Video info styling */
        .video-title {
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: white;
        }

        .video-meta {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        /* Upload button styling */
        .upload-btn {
            background-color: #fdaf30;
            color: #0f172a;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }

        .upload-btn:hover {
            background-color: #e69c1f;
            transform: translateY(-2px);
        }

        /* Modal styling */
        .modal-content {
            background-color: #1e293b;
            color: white;
            border: 1px solid #334155;
        }

        .modal-header,
        .modal-footer {
            border-color: #334155;
        }

        .form-control,
        .form-select {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: white !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #fdaf30 !important;
            box-shadow: 0 0 0 0.25rem rgba(253, 175, 48, 0.25) !important;
        }
    </style>
@endpush

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-white">Video Management</h2>
        <button class="btn upload-btn" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-upload me-2"></i> Upload Video
        </button>
    </div>

    <!-- Video Grid -->
    <div class="row g-4">
        @foreach ($videos as $video)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card video-card h-100">
                    <div class="video-thumbnail position-relative">
                        @if ($playingVideoId === $video->id)
                            <div class="ratio ratio-16x9">
                                <video id="video-{{ $video->id }}" class="w-100" controls playsinline>
                                    <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                                </video>
                            </div>
                        @else
                            <img src="{{ asset('storage/' . $video->thumbnail_path) }}" alt="{{ $video->title }}"
                                class="img-fluid w-100 h-100 object-fit-cover">
                            <div class="play-button" wire:click="playInlineVideo({{ $video->id }})">
                                <i class="fas fa-play"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="video-title mb-0">{{ $video->title }}</h5>
                            <div class="video-actions dropdown">
                                <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    {{-- <li>
                                        <a class="dropdown-item" href="#"
                                            wire:click.prevent="openEditModal({{ $video->id }})" data-bs-toggle="modal"
                                            data-bs-target="#editModal">
                                            <i class="fas fa-edit me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#"
                                            wire:click.prevent="confirmDelete({{ $video->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal">
                                            <i class="fas fa-trash me-2"></i>Delete
                                        </a>
                                    </li> --}}
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-edit me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#">
                                            <i class="fas fa-trash me-2"></i>Delete
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-chart-line me-2"></i>
                                            Analytics</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="video-meta d-flex justify-content-between">
                            <span><i class="far fa-eye me-1"></i> {{ number_format($video->views) }} views</span>
                            <span>{{ $video->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    <!-- Edit Video Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="
            background-color: #0f0f0f;
            border: 2px solid #d4a73f;
            border-radius: 20px;
            padding: 30px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        ">
                <!-- Modal Header -->
                <div class="modal-header border-0">
                    <div>
                        <img src="{{ asset('assets/img/custom/logo.png') }}" alt="Logo" style="height: 40px;">
                        <h4
                            style="margin: 10px 0 0; font-weight: 700; letter-spacing: 1px; color: #fff; text-transform: uppercase;">
                            WORLD <span style="color: #fff;">SKANDI</span>
                        </h4>
                        <span style="color: #d4a73f; font-size: 14px;">VIP</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body pt-0">
                    <h5 class="mb-3 text-center" style="font-weight: bold; letter-spacing: 1px;">
                        EDIT VIDEO
                    </h5>

                    <form wire:submit.prevent="updateVideo">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Video Title</label>
                                <input type="text" wire:model.defer="title"
                                    class="form-control bg-dark text-light border-secondary" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Category</label>
                                <select wire:model.defer="category_id"
                                    class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach(\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Description</label>
                            <textarea wire:model.defer="description"
                                class="form-control bg-dark text-light border-secondary" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Replace Video File (optional)</label>
                                <input type="file" wire:model="videoFile"
                                    class="form-control bg-dark text-light border-secondary">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Replace Thumbnail (optional)</label>
                                <input type="file" wire:model="thumbnailFile"
                                    class="form-control bg-dark text-light border-secondary">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Tags</label>
                                <input type="text" wire:model.defer="tags"
                                    class="form-control bg-dark text-light border-secondary"
                                    placeholder="comma separated tags">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Visibility</label>
                                <select wire:model.defer="visibility"
                                    class="form-select bg-dark text-light border-secondary">
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input bg-dark border-secondary" type="checkbox"
                                        wire:model.defer="allow_comments" id="edit_allow_comments">
                                    <label class="form-check-label text-light" for="edit_allow_comments">Allow
                                        Comments</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input bg-dark border-secondary" type="checkbox"
                                        wire:model.defer="featured" id="edit_featured">
                                    <label class="form-check-label text-light" for="edit_featured">Feature this
                                        video</label>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer border-0 justify-content-center mt-4">
                            <button type="button" class="btn" data-bs-dismiss="modal" style="
                            background-color: transparent;
                            border: 1px solid #999;
                            color: #ccc;
                            font-weight: 500;
                            padding: 12px 20px;
                            border-radius: 8px;
                        ">Cancel</button>

                            <button type="submit" class="btn" style="
                            background-color: #d4a73f;
                            color: #000;
                            font-weight: bold;
                            padding: 12px 20px;
                            border-radius: 8px;
                        ">
                                <i class="fas fa-save me-2"></i>Update Video
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Upload/Edit Video Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="
            background-color: #0f0f0f;
            border: 2px solid #d4a73f;
            border-radius: 20px;
            padding: 30px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        ">
                <!-- Modal Header -->
                <div class="modal-header border-0">
                    <div>
                        <img src="{{ asset('assets/img/custom/logo.png') }}" alt="Logo" style="height: 40px;">
                        <h4
                            style="margin: 10px 0 0; font-weight: 700; letter-spacing: 1px; color: #fff; text-transform: uppercase;">
                            WORLD <span style="color: #fff;">SKANDI</span>
                        </h4>
                        <span style="color: #d4a73f; font-size: 14px;">VIP</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body pt-0">
                    <h5 class="mb-3 text-center" style="font-weight: bold; letter-spacing: 1px;">
                        {{ $editing ? 'EDIT VIDEO' : 'UPLOAD NEW VIDEO' }}
                    </h5>

                    <form wire:submit.prevent="saveVideo">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Video Title</label>
                                <input type="text" wire:model.defer="title"
                                    class="form-control bg-dark text-light border-secondary" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Category</label>
                                <select wire:model.defer="category_id"
                                    class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach(\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Persons</label>
                                <select wire:model.defer="person_folder_id"
                                    class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Select Select Persons --</option>
                                    @foreach(\App\Models\PersonFolder::all() as $person)
                                        <option value="{{ $person->id }}">{{ $person->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Description</label>
                            <textarea wire:model.defer="description"
                                class="form-control bg-dark text-light border-secondary" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Video File</label>
                                <input type="file" wire:model="videoFile"
                                    class="form-control bg-dark text-light border-secondary" {{ !$editing ? 'required' : '' }}>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Thumbnail Image</label>
                                <input type="file" wire:model="thumbnailFile"
                                    class="form-control bg-dark text-light border-secondary">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Tags</label>
                                <input type="text" wire:model.defer="tags"
                                    class="form-control bg-dark text-light border-secondary"
                                    placeholder="comma separated tags">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Visibility</label>
                                <select wire:model.defer="visibility"
                                    class="form-select bg-dark text-light border-secondary">
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input bg-dark border-secondary" type="checkbox"
                                        wire:model.defer="allow_comments" id="allow_comments">
                                    <label class="form-check-label text-light" for="allow_comments">Allow
                                        Comments</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input bg-dark border-secondary" type="checkbox"
                                        wire:model.defer="featured" id="featured">
                                    <label class="form-check-label text-light" for="featured">Feature this video</label>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer border-0 justify-content-center mt-4">
                            <button type="button" class="btn" data-bs-dismiss="modal" style="
                            background-color: transparent;
                            border: 1px solid #999;
                            color: #ccc;
                            font-weight: 500;
                            padding: 12px 20px;
                            border-radius: 8px;
                        ">Cancel</button>

                            <button type="submit" class="btn" style="
                            background-color: #d4a73f;
                            color: #000;
                            font-weight: bold;
                            padding: 12px 20px;
                            border-radius: 8px;
                        ">
                                <i class="fas fa-save me-2"></i>{{ $editing ? 'Update' : 'Upload' }} Video
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>




    <!-- Delete Video Modal -->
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
                        style="margin: 10px 0 5px; font-weight: 700; letter-spacing: 1px; color: #fff; font-family: 'Poppins', sans-serif; text-transform: uppercase;">
                        WORLD <span style="color: #fff;">SKANDI</span>
                    </h4>
                    <span style="color: #d4a73f; font-size: 14px; letter-spacing: 1px;">VIP</span>
                </div>

                <!-- Trash Icon -->
                <div class="my-3" style="font-size: 3rem;">🗑️</div>

                <!-- Title -->
                <h5 style="font-weight: bold; letter-spacing: 1px;">DELETE VIDEO</h5>

                <!-- Message -->
                <p class="mb-4"
                    style="font-size: 16px; line-height: 1.6; font-family: 'Poppins', sans-serif; color: #ccc;">
                    Are you sure you want to delete this video? This action <strong>cannot</strong> be undone.
                </p>

                <!-- Buttons -->
                <div class="d-grid gap-2 mb-3">
                    <button wire:click="deleteVideo" type="button" class="btn" style="
                    background-color: #d4a73f;
                    color: #000;
                    font-weight: bold;
                    padding: 12px;
                    border-radius: 8px;
                ">
                        YES, DELETE VIDEO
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

                <!-- Terms (Optional) -->
                <p style="font-size: 12px; color: #999;">
                    By deleting, you confirm that this action is final and cannot be reversed.
                </p>
            </div>
        </div>
    </div>

</div>

@push('scripts')
    <script>
        // Initialize Plyr players when videos are played
        @foreach ($videos as $video)
            window.addEventListener('init-inline-plyr-{{ $video->id }}', () => {
                const player = new Plyr('#video-{{ $video->id }}', {
                    controls: [
                        'play-large', 'play', 'progress', 'current-time', 'mute',
                        'volume', 'settings', 'fullscreen'
                    ],
                    settings: ['quality', 'speed'],
                    speed: { selected: 1, options: [0.5, 1, 1.5, 2] }
                });
            });
        @endforeach

        // Modal show/hide events
        document.addEventListener('livewire:initialized', () => {
            const uploadModal = new bootstrap.Modal(document.getElementById('uploadModal'));

            Livewire.on('open-upload-modal', () => {
                uploadModal.show();
            });

            Livewire.on('close-upload-modal', () => {
                uploadModal.hide();
            });
        });

        // Modal show/hide events
        document.addEventListener('livewire:initialized', () => {
            const uploadModal = new bootstrap.Modal(document.getElementById('editModal'));

            Livewire.on('open-edit-modal', () => {
                uploadModal.show();
            });

            Livewire.on('close-edit-modal', () => {
                uploadModal.hide();
            });
        });

    </script>
@endpush