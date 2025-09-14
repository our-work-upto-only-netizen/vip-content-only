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

        .modal-header, .modal-footer {
            border-color: #334155;
        }

        .form-control, .form-select {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: white !important;
        }

        .form-control:focus, .form-select:focus {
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
                            <img src="{{ asset('storage/' . $video->thumbnail_path) }}" 
                                 alt="{{ $video->title }}"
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
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-chart-line me-2"></i>Analytics</a></li>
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

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $editing ? 'Edit Video' : 'Upload New Video' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="saveVideo">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Video Title</label>
                                <input type="text" wire:model.defer="title" class="form-control" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select wire:model.defer="category_id" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach(\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea wire:model.defer="description" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Video File</label>
                                <input type="file" wire:model="videoFile" class="form-control" {{ !$editing ? 'required' : '' }}>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Thumbnail Image</label>
                                <input type="file" wire:model="thumbnailFile" class="form-control">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tags</label>
                                <input type="text" wire:model.defer="tags" class="form-control" placeholder="comma separated tags">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Visibility</label>
                                <select wire:model.defer="visibility" class="form-select">
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" wire:model.defer="allow_comments" id="allow_comments">
                                    <label class="form-check-label" for="allow_comments">Allow Comments</label>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" wire:model.defer="featured" id="featured">
                                    <label class="form-check-label" for="featured">Feature this video</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>{{ $editing ? 'Update' : 'Upload' }} Video
                            </button>
                        </div>
                    </form>
                </div>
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
    </script>
@endpush