<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $doctor;
    public $stats;

    public function mount()
    {
        $token = Auth::user()->createToken("doctor-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/doctor/dashboard");

        if ($response->successful()) {
            $data = $response->json("data");
            $this->doctor = $data["doctor"];
            $this->stats = $data["stats"];
        } else {
            // Handle error
            $this->doctor = null;
            $this->stats = [
                "total_bookings" => 0,
                "pending_bookings" => 0,
                "confirmed_bookings" => 0,
                "treated_bookings" => 0,
                "canceled_bookings" => 0,
            ];
        }
    }

    public function render()
    {
        return view("livewire.doctor.dashboard");
    }
}

