<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class VolunteerManager extends Component
{
    use WithPagination;

    public $search = '';

    public $filterStatus = 'all'; // all, active, pending

    public $isAssignModalOpen = false;

    public $assigningUserId = null;

    public $selectedOrgId = null;

    public function render()
    {
        $query = User::where('role', 'volunteer');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('mobile', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filterStatus === 'active') {
            $query->where('is_active', true);
        } elseif ($this->filterStatus === 'pending') {
            $query->where('is_active', false);
        }

        return view('livewire.admin.volunteer-manager', [
            'volunteers' => $query->with('organizations')->paginate(10),
            'organizations' => Organization::where('is_deleted', false)->get(),
        ]);
    }

    public function toggleStatus($id)
    {
        $user = User::find($id);
        $user->is_active = ! $user->is_active;
        $user->save();
    }

    public function openAssignModal($id)
    {
        $this->assigningUserId = $id;
        $this->selectedOrgId = null;
        $this->isAssignModalOpen = true;
    }

    public function assignOrg()
    {
        if ($this->selectedOrgId) {
            $user = User::find($this->assigningUserId);
            $user->organizations()->syncWithoutDetaching([$this->selectedOrgId]);
            $this->isAssignModalOpen = false;
            $this->reset(['assigningUserId', 'selectedOrgId']);
        }
    }

    public function removeOrg($userId, $orgId)
    {
        $user = User::find($userId);
        $user->organizations()->detach($orgId);
    }

    public function closeModal()
    {
        $this->isAssignModalOpen = false;
    }
}
