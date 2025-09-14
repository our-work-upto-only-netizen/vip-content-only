<div class="card">
    <div class="card-body">
        @if (session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form wire:submit="save">
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" wire:model.defer="name" class="form-control">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-primary">Add Category</button>
        </form>
        <hr>
        <h5>All Categories</h5>
        <table class="table table-bordered mt-4">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            @if($editId === $category->id)
                                <input type="text" class="form-control" wire:model.defer="editName">
                                @error('editName') <small class="text-danger">{{ $message }}</small> @enderror
                            @else
                                {{ $category->name }}
                            @endif
                        </td>
                        <td>
                            @if($editId === $category->id)
                                <button class="btn btn-sm btn-success" wire:click="update({{ $category->id }})">Save</button>
                                <button class="btn btn-sm btn-secondary" wire:click="cancelEdit">Cancel</button>
                            @else
                                <button class="btn btn-sm btn-primary"
                                    wire:click="startEdit({{ $category->id }}, '{{ $category->name }}')">Edit</button>
                                <button class="btn btn-sm btn-danger" wire:click="delete({{ $category->id }})">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>