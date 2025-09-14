@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/plyr@3.7.8/dist/plyr.css" />
    <style>
        /* Person Profile Header */
        .person-header {
            background: linear-gradient(135deg, #1a2035 0%, #0d111f 100%);
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid #2d3748;
            position: relative;
            overflow: hidden;
        }

        .person-header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 30%;
            background: linear-gradient(90deg, transparent 0%, rgba(253, 175, 48, 0.05) 100%);
        }

        .person-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(253, 175, 48, 0.5);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 2;
            position: relative;
        }

        .person-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin: 1rem 0 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .person-stats {
            display: flex;
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            color: #a0aec0;
        }

        .stat-item i {
            color: #fdaf30;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        /* Video Grid */
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .video-card {
            background: #1a2035;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #2d3748;
            transition: all 0.3s ease;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border-color: rgba(253, 175, 48, 0.3);
        }

        .video-thumbnail {
            position: relative;
            height: 160px;
            overflow: hidden;
        }

        .video-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .video-card:hover .video-thumbnail img {
            transform: scale(1.05);
        }

        .play-indicator {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: rgba(253, 175, 48, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 2;
        }

        .video-thumbnail:hover .play-indicator {
            opacity: 1;
        }

        .play-indicator i {
            color: white;
            font-size: 1.5rem;
            margin-left: 5px;
        }

        /* Video player container */
        .video-player-container {
            position: relative;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            overflow: hidden;
            background: #000;
        }

        .video-card:hover .play-indicator {
            opacity: 1;
        }

        .play-indicator i {
            color: white;
            font-size: 1.2rem;
            margin-left: 3px;
        }

        .video-info {
            padding: 1rem;
        }

        .video-title {
            color: white;
            font-weight: 600;
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            color: #a0aec0;
            font-size: 0.85rem;
        }

        /* Plyr Overrides */
        .plyr--video {
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .plyr__controls {
            background: rgba(26, 32, 53, 0.9) !important;
        }

        .plyr__control:hover,
        .plyr__control[aria-expanded="true"] {
            background: #fdaf30 !important;
        }

        .plyr--full-ui input[type="range"] {
            color: #fdaf30 !important;
        }


        /*  */
        /* Center the header content and apply responsive behavior */
        .person-header-content {
            justify-content: center;
            align-items: center;
        }

        @media (min-width: 768px) {
            .person-header-content {
                justify-content: flex-start;
                align-items: flex-start;
            }
        }

        /* Make avatar smaller on mobile */
        .person-avatar {
            width: 80px;
            height: 80px;
        }

        @media (min-width: 768px) {
            .person-avatar {
                width: 100px;
                height: 100px;
            }
        }

        /* Make name smaller on mobile */
        .person-name {
            font-size: 1.3rem;
            margin-top: 0.5rem;
        }

        @media (min-width: 768px) {
            .person-name {
                font-size: 1.8rem;
            }
        }

        /* Stats layout: stack on mobile, inline on desktop */
        .person-stats {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            align-items: center;
            margin-top: 1rem;
        }

        @media (min-width: 768px) {
            .person-stats {
                flex-direction: row;
                align-items: flex-start;
                justify-content: flex-start;
                gap: 1.5rem;
            }
        }

        /* Reduce stat font size on small screens */
        .stat-item {
            font-size: 0.9rem;
            color: #a0aec0;
        }

        @media (max-width: 480px) {
            .stat-item {
                font-size: 0.8rem;
            }
        }

        /* Add top margin on small screens only */
        @media (max-width: 767px) {
            .person-header {
                margin-top: 100px;
            }
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/plyr@3.7.8/dist/plyr.min.js"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            let currentPlayer = null;

            Livewire.on('videoSelected', (videoId) => {
                // Pause and destroy previous player if exists
                if (currentPlayer) {
                    currentPlayer.pause();
                    currentPlayer.destroy();
                }

                // Initialize new player with autoplay
                const playerElement = document.getElementById(`player-${videoId}`);
                if (playerElement) {
                    currentPlayer = new Plyr(playerElement, {
                        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'captions', 'settings', 'fullscreen'],
                        ratio: '16:9',
                        autoplay: true, // Enable autoplay
                        clickToPlay: false // Disable click-to-play since we're autoplaying
                    });

                    // Ensure the video plays automatically
                    currentPlayer.on('ready', event => {
                        currentPlayer.play().catch(e => {
                            console.log('Autoplay prevented:', e);
                            // Fallback: Show play button if autoplay is blocked
                            currentPlayer.toggleControls(true);
                        });
                    });
                }
            });

            Livewire.on('videoClosed', () => {
                if (currentPlayer) {
                    currentPlayer.pause();
                    currentPlayer.destroy();
                    currentPlayer = null;
                }
            });
        });
    </script>
@endpush


<div class="container mx-auto px-4 py-8">
    <!-- Person Profile Header -->
    <div class="person-header p-3 mt-md-4 mb-4" style="
    background-color: #0f0f0f;
    border: 2px solid #d4a73f;
    border-radius: 20px;
    padding: 30px;
    color: #fff;
    font-family: 'Poppins', sans-serif;
">
        <div
            class="person-header-content d-flex flex-column flex-md-row align-items-center text-center text-md-start gap-3">
            <!-- Avatar -->
            <div class="position-relative">
                @if($personFolder->image)
                    <img src="{{ asset('storage/' . $personFolder->image) }}" alt="{{ $personFolder->name }}"
                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 2px solid #d4a73f;">
                @else
                    <div style="width: 80px; height: 80px; border-radius: 50%; background-color: #333;"
                        class="d-flex align-items-center justify-content-center border border-warning">
                        <i class="fas fa-user text-light fs-3"></i>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div class="mt-3 mt-md-0 ms-md-3">
                <!-- Name -->
                <h4 style="font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #fff;">
                    {{ $personFolder->name }}
                </h4>

                <!-- Stats -->
                <div class="d-flex flex-row justify-content-center justify-content-md-start mt-2">
                    <div class="stat-item me-4"
                        style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <i class="fas fa-video text-warning" style="font-size: 16px;"></i>
                        <span style="font-size: 13px; color: #ccc;">{{ $videos->count() }} Videos</span>
                    </div>
                    <div class="stat-item me-4"
                        style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <i class="fas fa-eye text-warning" style="font-size: 16px;"></i>
                        <span style="font-size: 13px; color: #ccc;">{{ number_format($videos->sum('views')) }}
                            Views</span>
                    </div>
                    <div class="stat-item"
                        style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <i class="fas fa-calendar-alt text-warning" style="font-size: 16px;"></i>
                        <span style="font-size: 13px; color: #ccc;">Joined
                            {{ $personFolder->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Enhanced Video Player Section with Bootstrap -->
    @if($playingVideo)
        <div class="row mb-4">
            <div class="col-lg-8 offset-lg-2">
                <div class="card bg-dark text-white border-0 shadow-lg">
                    <div class="card-body p-0 position-relative">
                        <!-- Video Player -->
                        <div class="ratio ratio-16x9">
                            <video id="player-{{ $playingVideo->id }}" class="w-100" controls playsinline
                                data-poster="{{ asset('storage/' . $playingVideo->thumbnail_path) }}" wire:ignore.self>
                                <source src="{{ asset('storage/' . $playingVideo->video_path) }}" type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <!-- Video Info and Controls -->
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h4 class="card-title mb-1">{{ $playingVideo->title }}</h4>
                                    <p class="text-muted small mb-2">
                                        <i class="far fa-eye me-1"></i> {{ number_format($playingVideo->views) }} views
                                        <span class="mx-2">•</span>
                                        {{ $playingVideo->created_at->format('M j, Y') }}
                                    </p>
                                </div>
                                <button wire:click="closeVideo" class="btn btn-sm btn-outline-light rounded-circle"
                                    aria-label="Close video player">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Additional Video Actions -->
                            <div class="d-flex align-items-center mt-2">
                                <button class="btn btn-sm btn-outline-light me-2">
                                    <i class="far fa-thumbs-up me-1"></i> Like
                                </button>
                                <button class="btn btn-sm btn-outline-light me-2">
                                    <i class="far fa-comment me-1"></i> Comment
                                </button>
                                <button class="btn btn-sm btn-outline-light">
                                    <i class="fas fa-share me-1"></i> Share
                                </button>

                                <div class="ms-auto dropdown">
                                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button"
                                        id="videoOptionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="videoOptionsDropdown">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-save me-2"></i> Save</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-flag me-2"></i>
                                                Report</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-download me-2"></i>
                                                Download</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Video Grid -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
        @forelse($videos as $video)
            <a href="{{ route('frontend.preview-video', ['id' => $video->id]) }}">
                <div class="col" wire:key="video-{{ $video->id }}">
                    <div class="video-card" style="
                                        background-color: #0f0f0f;
                                        border: 2px solid #d4a73f;
                                        border-radius: 16px;
                                        padding: 10px;
                                        color: #fff;
                                    ">
                        <!-- Thumbnail -->
                        <div class="video-thumbnail cursor-pointer" wire:click="playVideo({{ $video->id }})">
                            @if ($video->temporary_thumbnail_url)
                                <img src="{{ $video->temporary_thumbnail_url }}" alt="{{ $video->title }}"
                                    style="width: 100%; border-radius: 8px;">
                            @else
                                <p>No thumbnail available</p>
                            @endif
                            <div class="play-indicator">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="video-info mt-2 text-center">
                            <h6 class="video-title mb-1" style="font-weight: 600; font-size: 14px; color: #fff;">
                                {{ $video->title }}
                            </h6>
                            <div class="video-meta" style="font-size: 13px; color: #ccc;">
                                <span class="me-2">
                                    <i class="far fa-eye text-warning me-1"></i>{{ number_format($video->views) }}
                                </span>
                                <span>{{ $video->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-12 text-center py-5">
                <p style="color: #ccc; font-size: 16px;">
                    😢 No videos found in this section.
                </p>
            </div>
        @endforelse

    </div>
</div>