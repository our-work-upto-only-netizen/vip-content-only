<div>
    <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Upload Video to Wasabi Storage</h2>

        @if (session('message'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                {{ session('message') }}
            </div>
        @endif

        @if($error)
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                {{ $error }}
            </div>
        @endif

        <form wire:submit.prevent="uploadVideo">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="video">Select Video</label>
                <input type="file" id="video" wire:model="video"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    accept="video/mp4,video/quicktime,video/x-msvideo">
                @error('video') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Upload Video</span>
                <span wire:loading>Uploading...</span>
            </button>

            @if($uploadProgress > 0 && $uploadProgress < 100)
                <div class="mt-4">
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $uploadProgress }}%"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">Uploading: {{ round($uploadProgress) }}%</p>
                </div>
            @endif

            @if($uploadComplete && $fileUrl)
                <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                    <p class="text-blue-700">Upload complete!</p>
                    <a href="{{ $fileUrl }}" target="_blank" class="text-blue-500 hover:underline mt-2 inline-block">
                        View uploaded video
                    </a>
                </div>
            @endif
        </form>
    </div>


    {{-- get videos --}}
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-4">Your Videos</h3>

        @if(count($videos) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($videos as $video)
                    <div class="border rounded-lg overflow-hidden shadow-sm">
                        <div class="bg-gray-100 p-4">
                            <video class="w-full" controls>
                                <source src="{{ $video['url'] }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <div class="p-4">
                            <h4 class="font-medium truncate">{{ $video['name'] }}</h4>
                            <p class="text-sm text-gray-600 mt-1">{{ $video['size'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Uploaded: {{ date('M d, Y H:i', $video['last_modified']) }}
                            </p>
                            <div class="mt-2 flex space-x-2">
                                <a href="{{ $video['url'] }}" target="_blank" class="text-blue-500 hover:text-blue-700 text-sm">
                                    View
                                </a>
                                <button wire:click="deleteVideo('{{ $video['path'] }}')"
                                    class="text-red-500 hover:text-red-700 text-sm">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No videos found.</p>
        @endif
    </div>
    {{-- video --}}
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('upload-progress', (event) => {
                @this.uploadProgress = event.detail.progress;
            });
        });
    </script>
</div>