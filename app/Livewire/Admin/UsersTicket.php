<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SupportTicket;

class UsersTicket extends Component
{
    use WithPagination;

    public $showModal = false;
    public $selectedTicket;

    public function deleteTicket($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->delete();

        session()->flash('success', '✅ Ticket wurde gelöscht.');
    }

    public function viewTicket($id)
    {
        $this->selectedTicket = SupportTicket::findOrFail($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset('selectedTicket');
    }

    public function render()
    {
        return view('livewire.admin.users-ticket', [
            'tickets' => SupportTicket::latest()->paginate(10),
        ])->layout('components.layouts.admin_app');
    }
}
