<?php

namespace App\Livewire\Secretary;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $secretary;
    public $doctor;
    public $stats;

    public function mount()
    {
        $token = Auth::user()->createToken("secretary-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/secretary/dashboard");

        if ($response->successful()) {
            $data = $response->json("data");
            $this->secretary = $data["secretary"];
            $this->doctor = $data["doctor"];
            $this->stats = $data["stats"];
        } else {
            // Handle error
            $this->secretary = null;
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
        return view("livewire.secretary.dashboard");
    }
}

