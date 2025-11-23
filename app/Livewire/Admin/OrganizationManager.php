<?php

namespace App\Livewire\Admin;

use App\Models\Organization;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class OrganizationManager extends Component
{
    use WithFileUploads;

    public $isModalOpen = false;

    public $isEditing = false;

    public $editingId = null;

    #[Rule('required|min:3')]
    public $name = '';

    #[Rule('nullable')]
    public $pan_number = '';

    #[Rule('nullable')]
    public $reg_number_80g = '';

    #[Rule('nullable')]
    public $upi_id = '';

    #[Rule('nullable')]
    public $bank_details = '';

    #[Rule('nullable')]
    public $website = '';

    #[Rule('nullable')]
    public $footer_text = '';

    #[Rule('nullable|image|max:1024')]
    public $logo;

    #[Rule('nullable|image|max:1024')]
    public $qr;

    public function render()
    {
        return view('livewire.admin.organization-manager', [
            'organizations' => Organization::where('is_deleted', false)->get(),
        ]);
    }

    public function create()
    {
        $this->resetValidation();
        $this->reset(['name', 'pan_number', 'reg_number_80g', 'upi_id', 'bank_details', 'website', 'footer_text', 'logo', 'qr', 'editingId', 'isEditing']);
        $this->isModalOpen = true;
        $this->isEditing = false;
    }

    public function edit($id)
    {
        $this->resetValidation();
        $this->reset(['logo', 'qr']); // Don't reset text fields yet
        $org = Organization::find($id);
        $this->editingId = $id;
        $this->name = $org->name;
        $this->pan_number = $org->pan_number;
        $this->reg_number_80g = $org->reg_number_80g;
        $this->upi_id = $org->upi_id;
        $this->bank_details = $org->bank_details;
        $this->website = $org->website;
        $this->footer_text = $org->footer_text;

        $this->isModalOpen = true;
        $this->isEditing = true;
    }

    public function store()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'pan_number' => $this->pan_number,
            'reg_number_80g' => $this->reg_number_80g,
            'upi_id' => $this->upi_id,
            'bank_details' => $this->bank_details,
            'website' => $this->website,
            'footer_text' => $this->footer_text,
        ];

        if ($this->logo) {
            $data['logo_path'] = $this->logo->store('logos', 'public');
        }
        if ($this->qr) {
            $data['qr_path'] = $this->qr->store('qrs', 'public');
        }

        if ($this->isEditing) {
            Organization::find($this->editingId)->update($data);
        } else {
            Organization::create($data);
        }

        $this->isModalOpen = false;
        $this->reset(['name', 'pan_number', 'reg_number_80g', 'upi_id', 'bank_details', 'website', 'footer_text', 'logo', 'qr', 'editingId', 'isEditing']);
    }

    public function delete($id)
    {
        Organization::find($id)->update(['is_deleted' => true]);
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }
}
