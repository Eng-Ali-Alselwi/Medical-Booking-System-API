<?php

namespace App\Livewire\File;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Upload extends Component
{
    use WithFileUploads;

    public $file;
    public $fileType;

    protected $rules = [
        'file' => 'required|file|mimes:jpg,png|max:2048',
        'fileType' => 'required|in:doctor_profile,clinic_logo',
    ];

    public function uploadFile()
    {
        $this->validate();

        $user = Auth::user();
        $token = $user->createToken('file-upload-token')->plainTextToken;

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token,
        ])->attach(
            'file', $this->file->get(), $this->file->getClientOriginalName()
        )->post(config('app.url') . '/api/upload/' . $this->fileType);

        if ($response->successful()) {
            session()->flash('message', 'File uploaded successfully.');
            $this->reset(['file', 'fileType']);
        } else {
            session()->flash('error', 'Failed to upload file.');
        }
    }

    public function render()
    {
        return view('livewire.file.upload');
    }
}

