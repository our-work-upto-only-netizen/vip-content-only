<div>
    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="uploadVideo" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="video">Upload Video</label>
            <input type="file" wire:model="video" class="form-control" id="video">
            @error('video') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    @if ($videoUrl)
        <div class="mt-4">
            <p>Uploaded Video:</p>
            <video width="320" height="240" controls>
                <source src="{{ $videoUrl }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    @endif


    <div class="container py-4">
    <h3>📺 Video Gallery</h3>

    @if (count($videos))
        <div class="row">
            @foreach ($videos as $videoUrl)
                <div class="col-md-4 mb-3">
                    {{-- {{ dd($videoUrl) }} --}}
                    <video width="100%" height="240" controls>
                        <source src="{{ $videoUrl }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @endforeach
        </div>
    @else
        <p>No videos found.</p>
    @endif
</div>

</div>
