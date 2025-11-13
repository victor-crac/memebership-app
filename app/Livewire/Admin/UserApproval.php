<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class UserApproval extends Component
{   


    public $pendingUsers, $selectedUser, $comments;

    public function mount()
    {
        $this->loadPending();
    }

    public function loadPending()
    {
        $this->pendingUsers = User::where('status', 'pending')->get();
    }

    public function selectUser($id)
    {
        $this->selectedUser = User::find($id);
        $this->comments = '';
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 'active',
            'rejection_reason' => null,
        ]);

        // Optional: send notification/email
        $this->dispatch('notify', message: 'User approved successfully.');
        $this->loadPending();
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 'rejected',
            'rejection_reason' => $this->comments,
        ]);

        $this->dispatch('notify', message: 'User rejected and notified.');
        $this->loadPending();
    }
    
    public function render()
    {
        return view('livewire.admin.user-approval');
    }
}
