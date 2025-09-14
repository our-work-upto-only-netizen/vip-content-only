<?php

namespace App\Livewire\Admin\Category;

use Livewire\Component;
use App\Models\Category;

class CategoryManager extends Component
{
    public $name;
    public $categories;
    public $editId = null;
    public $editName;

    public function mount()
    {
        $this->loadCategories();
    }

    public function loadCategories()
    {
        $this->categories = Category::latest()->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create(['name' => $this->name]);

        $this->reset('name');
        $this->loadCategories();

        session()->flash('success', 'Category added!');
    }

    public function startEdit($id, $name)
    {
        $this->editId = $id;
        $this->editName = $name;
    }

    public function cancelEdit()
    {
        $this->reset(['editId', 'editName']);
    }

    public function update($id)
    {
        $this->validate([
            'editName' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $this->editName;
        $category->save();

        $this->cancelEdit();
        $this->loadCategories();

        session()->flash('success', 'Category updated!');
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        $this->loadCategories();
    }
    public function render()
    {
        return view('livewire.admin.category.category-manager')->layout('components.layouts.admin_app');
    }
}
