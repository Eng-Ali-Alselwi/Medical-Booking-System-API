<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Ratings extends Component
{
    use WithPagination;

    public $perPage = 10;

    public function render()
    {
        $token = Auth::user()->createToken("doctor-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/doctor/ratings", [
            "per_page" => $this->perPage,
        ]);

        $ratings = [];
        if ($response->successful()) {
            $ratings = $response->json();
        }

        return view("livewire.doctor.ratings", [
            "ratings" => $ratings,
        ]);
    }
}

