<?php

namespace App\Livewire\Booking;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Manage extends Component
{
    use WithPagination;

    public $search = "";
    public $status = "";
    public $perPage = 10;

    protected $queryString = ["search" => ["except" => ""], "status" => ["except" => ""]];

    public function render()
    {
        $user = Auth::user();
        $role = $user->role;
        $token = $user->createToken("booking-manage-token")->plainTextToken;

        $apiUrl = config("app.url") . "/api/{$role}/bookings";

        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get($apiUrl, [
            "search" => $this->search,
            "status" => $this->status,
            "per_page" => $this->perPage,
        ]);

        $bookings = [];
        if ($response->successful()) {
            $bookings = $response->json();
        }

        return view("livewire.booking.manage", [
            "bookings" => $bookings,
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updateBookingStatus($bookingId, $newStatus)
    {
        $user = Auth::user();
        $role = $user->role;
        $token = $user->createToken("booking-update-token")->plainTextToken;

        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->put(config("app.url") . "/api/{$role}/bookings/{$bookingId}/status", [
            "status" => $newStatus,
        ]);

        if ($response->successful()) {
            session()->flash("message", "Booking status updated successfully.");
        } else {
            session()->flash("error", "Failed to update booking status.");
        }

        $this->render(); // Refresh the component
    }
}

