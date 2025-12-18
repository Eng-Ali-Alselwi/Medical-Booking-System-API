<?php

namespace App\Livewire\Patient;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $user;
    public $stats;

    public function mount()
    {
        $token = Auth::user()->createToken("patient-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/patient/dashboard");

        if ($response->successful()) {
            $data = $response->json("data");
            $this->user = $data["user"];
            $this->stats = $data["stats"];
        } else {
            // Handle error
            $this->user = null;
            $this->stats = [
                "total_bookings" => 0,
                "pending_bookings" => 0,
                "confirmed_bookings" => 0,
                "treated_bookings" => 0,
                "canceled_bookings" => 0,
                "unread_notifications" => 0,
            ];
        }
    }

    public function render()
    {
        return view("livewire.patient.dashboard");
    }
}

