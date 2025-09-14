<div class="card">
    <div class="card-body">

        @if (session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form wire:submit.prevent="upload" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Video Title</label>
                <input type="text" wire:model.defer="title" class="form-control">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea wire:model.defer="description" class="form-control" rows="4"></textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Select Video File</label>
                <input type="file" wire:model="video" class="form-control">
                @error('video') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Thumbnail Image</label>
                <input type="file" wire:model="thumbnail" class="form-control">
                @error('thumbnail') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tags <small class="text-muted">(comma separated)</small></label>
                <input type="text" wire:model.defer="tags" class="form-control">
                @error('tags') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select wire:model.defer="category_id" class="form-control">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Visibility</label>
                <select wire:model.defer="visibility" class="form-control">
                    <option value="public">Public</option>
                    <option value="private">Private</option>
                    <option value="unlisted">Unlisted</option>
                </select>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" wire:model.defer="allow_comments" id="allow_comments">
                <label class="form-check-label" for="allow_comments">Allow Comments</label>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" wire:model.defer="featured" id="featured">
                <label class="form-check-label" for="featured">Feature this video</label>
            </div>

            <button type="submit" class="btn btn-primary">Upload Video</button>
        </form>
    </div>
</div>