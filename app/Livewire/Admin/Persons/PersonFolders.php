<?php

namespace App\Livewire\Admin\Persons;

use Livewire\Component;
use App\Models\PersonFolder as PersonFolderModel;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class PersonFolders extends Component
{
    use WithFileUploads;

    public $name, $image;
    public $editId = null, $editName, $editImage;
    public $deleteId = null;
    public $personFolders;

    public function mount()
    {
        $this->loadPersonFolders();
    }

    public function loadPersonFolders()
    {
        $this->personFolders = PersonFolderModel::latest()->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'image' => 'required',
        ]);

        $imagePath = $this->image ? $this->image->store('person-folders', 'public') : null;

        PersonFolderModel::create([
            'name' => $this->name,
            'image' => $imagePath,
        ]);

        $this->reset(['name', 'image']);
        $this->loadPersonFolders();

        session()->flash('success', 'Person folder added!');
    }

    public function startEdit($id, $name)
    {
        $this->editId = $id;
        $this->editName = $name;
    }

    public function cancelEdit()
    {
        $this->reset(['editId', 'editName', 'editImage']);
    }

    public function update($id)
    {
        $this->validate([
            'editName' => 'required|string|max:255'
        ]);

        $folder = PersonFolderModel::findOrFail($id);

        if ($this->editImage) {
            // Delete old image
            if ($folder->image && Storage::disk('public')->exists($folder->image)) {
                Storage::disk('public')->delete($folder->image);
            }
            // Upload new image
            $folder->image = $this->editImage->store('person-folders', 'public');
        }

        $folder->name = $this->editName;
        $folder->save();

        $this->cancelEdit();
        $this->loadPersonFolders();

        session()->flash('success', 'Person folder updated!');
    }


    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function deleteFolder()
    {
        $folder = PersonFolderModel::find($this->deleteId);
        if ($folder) {
            if ($folder->image && Storage::disk('public')->exists($folder->image)) {
                Storage::disk('public')->delete($folder->image);
            }
            $folder->delete();
            session()->flash('success', 'Person folder deleted successfully!');
        }

        $this->deleteId = null;
        $this->dispatch('modal-hide', 'deleteModal');
    }


    public function render()
    {
        return view('livewire.admin.persons.person-folders')->layout('components.layouts.admin_app');
    }
}
