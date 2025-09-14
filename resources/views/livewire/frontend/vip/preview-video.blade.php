@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/plyr@3.7.8/dist/plyr.css" />
    <style>
        /* Base Styling */
        .video-page {
            background-color: #0f0f0f;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
        }

        /* Video Player Container */
        .video-container {
            max-width: 1400px;
            /* bigger container */
            margin: 0 auto;
            padding: 0 1rem;
        }

        .plyr-container,
        #player {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9;
            /* ensures nice widescreen scaling */
            border-radius: 12px;
        }

        #player {
            width: 100%;
            height: 650px;
            /* fixed height */
            object-fit: cover;
        }

        /* Video Player Card */
        .video-card {
            background-color: #0f0f0f;
            border: 2px solid #d4a73f;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Video Player */
        .plyr--video {
            border-radius: 0;
        }

        .plyr__controls {
            background: rgba(15, 15, 15, 0.9) !important;
            border-top: 1px solid #333;
        }

        .plyr__control:hover,
        .plyr__control[aria-expanded="true"] {
            background: #d4a73f !important;
            color: #000 !important;
        }

        .plyr--full-ui input[type="range"] {
            color: #d4a73f !important;
        }

        /* Video Info Section */
        .video-info {
            padding: 1.5rem;
        }

        .video-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .video-description {
            color: #bbb;
            margin: 1rem 0;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .video-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #aaa;
            font-size: 0.85rem;
        }

        .video-meta-item {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .video-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.3rem;
            flex-wrap: wrap;
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .action-btn:hover {
            background: #d4a73f;
            color: #000;
        }

        .action-btn.active {
            background: #d4a73f;
            color: #000;
        }

        .action-btn i {
            font-size: 0.9rem;
        }

        .close-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(0, 0, 0, 0.7);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: white;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .close-btn:hover {
            background: #d4a73f;
            color: #000;
        }

        .ad-banner {
            background: rgba(255, 255, 255, 0.05);
            border: 1px dashed #d4a73f;
            padding: 1rem;
            text-align: center;
            margin: 1.5rem 0;
            border-radius: 8px;
            color: #aaa;
        }

        /*  */
        .video-description-box {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            border-left: 3px solid #d4a73f;
        }

        .video-description {
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .video-description.expanded {
            -webkit-line-clamp: unset;
        }

        .read-more-btn {
            background: none;
            border: none;
            color: #d4a73f;
            font-size: 0.9rem;
            cursor: pointer;
            padding: 0;
            font-weight: 500;
        }

        .read-more-btn:hover {
            text-decoration: underline;
        }


        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .video-card {
                margin-top: 80px;
            }

            .video-title {
                font-size: 1.2rem;
            }

            .video-actions {
                gap: 0.3rem;
            }

            .action-btn {
                padding: 0.3rem 0.6rem;
                font-size: 0.8rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/plyr@3.7.8/dist/plyr.min.js"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            const player = new Plyr('#player', {
                controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'fullscreen'],
                ratio: '16:9'
            });

            // Track view when video starts playing
            player.on('play', event => {
                @this.incrementViews();

                // Optional: Show ad after 5 seconds of playback
                setTimeout(() => {
                    @this.showAd();
                }, 5000);
            });

            // Autoplay when ready (may be blocked by browser)
            player.on('ready', event => {
                player.play().catch(e => {
                    console.log('Autoplay prevented:', e);
                });
            });
        });
    </script>
@endpush

<div class="video-page">
    <div class="video-container">
        <div class="video-card" style="">
            <!-- Close Button -->
            <button wire:click="closeVideo" class="close-btn" aria-label="Close video player">
                <i class="fas fa-times"></i>
            </button>

            <!-- Video Player -->
            <video id="player" class="w-100" controls playsinline data-poster="{{ $playingVideo->thumbnail_path }}"
                wire:ignore>
                <source src="{{ $playingVideo->video ?? "" }}" type="video/mp4" />
                Your browser does not support the video tag.
            </video>

            <!-- Video Info -->
            <div class="video-info">
                <h1 class="video-title">{{ $playingVideo->title }}</h1>

                <div class="video-actions">
                    <button class="action-btn {{ $isLiked ? 'active' : '' }}" wire:click="toggleLike">
                        <i class="fas fa-thumbs-up"></i> Like ({{ $likeCount ?? '' }})
                    </button>

                    <button class="action-btn" onclick="sharePage()">
                        <i class="fas fa-share-alt"></i> Share
                    </button>

                    <script>
                        function sharePage() {
                            if (navigator.share) {
                                navigator.share({
                                    title: document.title,
                                    text: 'Check this out!',
                                    url: window.location.href
                                }).catch((error) => console.log('Error sharing:', error));
                            } else {
                                alert("Sharing not supported in this browser. Please use the copy/share links.");
                            }
                        }
                    </script>
                </div>

                <div class="video-meta">
                    <span class="video-meta-item">
                        <i class="fas fa-eye"></i> {{ number_format($playingVideo->views) }} views
                    </span>
                    <span class="video-meta-item">
                        <i class="fas fa-calendar-alt"></i> {{ $playingVideo->created_at->format('M j, Y') }}
                    </span>
                    @if($playingVideo->duration)
                        <span class="video-meta-item">
                            <i class="fas fa-clock"></i> {{ $playingVideo->duration }}
                        </span>
                    @endif
                </div>

                <!-- Optional Ad Banner -->
                @if($showAd)
                    <div class="ad-banner">
                        <p>Advertisement</p>
                        <!-- Ad content would go here -->
                        <button wire:click="closeAd" class="action-btn" style="margin-top: 0.5rem;">
                            <i class="fas fa-times"></i> Close Ad
                        </button>
                    </div>
                @endif
                <!-- Short Description Section -->
                <div class="video-description-box">
                    <p class="video-description">
                        @if($playingVideo->description)
                            {{ $playingVideo->description }}
                        @else
                            No description available for this video.
                        @endif
                    </p>
                    @if(strlen($playingVideo->description) > 150)
                        <button wire:click="toggleDescription" class="read-more-btn">
                            {{ $showFullDescription ? 'Show Less' : 'Read More' }}
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Share Modal -->
    @if($showShareModal)
        <div class="modal-overlay">
            <div class="modal-content">
                <h3>Share Video</h3>
                <div class="share-options">
                    <button class="share-btn" wire:click="shareTo('facebook')">
                        <i class="fab fa-facebook"></i> Facebook
                    </button>
                    <button class="share-btn" wire:click="shareTo('twitter')">
                        <i class="fab fa-twitter"></i> Twitter
                    </button>
                    <button class="share-btn" wire:click="copyLink">
                        <i class="fas fa-link"></i> Copy Link
                    </button>
                </div>
                <button class="modal-close" wire:click="closeShareModal">Close</button>
            </div>
        </div>
    @endif

    <!-- Report Modal -->
    @if($showReportModal)
        <div class="modal-overlay">
            <div class="modal-content">
                <h3>Report Video</h3>
                <select wire:model="reportReason">
                    <option value="">Select a reason</option>
                    <option value="copyright">Copyright infringement</option>
                    <option value="inappropriate">Inappropriate content</option>
                    <option value="spam">Spam or misleading</option>
                    <option value="other">Other</option>
                </select>
                @if($reportReason)
                    <textarea wire:model="reportDetails" placeholder="Additional details"></textarea>
                    <button class="submit-btn" wire:click="submitReport">Submit Report</button>
                @endif
                <button class="modal-close" wire:click="closeReportModal">Cancel</button>
            </div>
        </div>
    @endif
</div>