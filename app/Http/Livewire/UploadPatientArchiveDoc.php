<?php

namespace App\Http\Livewire;

use App\Models\Patient;
use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UploadPatientArchiveDoc extends Component
{
    use WithFileUploads;

    public Patient $patient;

    #[Validate('required|string') ]
    public string $description;

    #[Validate('required|file|mimes:pdf|max:20480') ]
    public UploadedFile $file;

    public function render()
    {
        return view('livewire.upload-patient-archive-doc');
    }

    public function save()
    {
        $this->validate();
        $disk = config('services.default_archive_disk', 'local');

        /* $this->file-> */
    }
}
