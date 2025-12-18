<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Absences extends Component
{
    use WithPagination;

    public $start_date;
    public $end_date;
    public $reason;
    public $perPage = 10;

    protected $rules = [
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'reason' => 'nullable|string|max:255',
    ];

    public function render()
    {
        $token = Auth::user()->createToken("doctor-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/doctor/absences", [
            "per_page" => $this->perPage,
        ]);

        $absences = [];
        if ($response->successful()) {
            $absences = $response->json();
        }

        return view("livewire.doctor.absences", [
            "absences" => $absences,
        ]);
    }

    public function createAbsence()
    {
        $this->validate();

        $token = Auth::user()->createToken("doctor-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->post(config("app.url") . "/api/doctor/absences", [
            "start_date" => $this->start_date,
            "end_date" => $this->end_date,
            "reason" => $this->reason,
        ]);

        if ($response->successful()) {
            session()->flash("message", "Absence created successfully.");
            $this->reset(["start_date", "end_date", "reason"]);
        } else {
            session()->flash("error", "Failed to create absence.");
        }

        $this->render();
    }

    public function deleteAbsence($absenceId)
    {
        $token = Auth::user()->createToken("doctor-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->delete(config("app.url") . "/api/doctor/absences/{$absenceId}");

        if ($response->successful()) {
            session()->flash("message", "Absence deleted successfully.");
        } else {
            session()->flash("error", "Failed to delete absence.");
        }

        $this->render();
    }
}

