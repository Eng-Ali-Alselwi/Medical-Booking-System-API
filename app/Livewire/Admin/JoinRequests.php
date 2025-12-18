<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class JoinRequests extends Component
{
    use WithPagination;

    public $search = "";
    public $status = "pending";
    public $perPage = 10;

    protected $queryString = ["search" => ["except" => ""], "status" => ["except" => "pending"]];

    public function render()
    {
        $token = Auth::user()->createToken("admin-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/admin/join-requests", [
            "search" => $this->search,
            "status" => $this->status,
            "per_page" => $this->perPage,
        ]);

        $joinRequests = [];
        if ($response->successful()) {
            $joinRequests = $response->json();
        }

        return view("livewire.admin.join-requests", [
            "joinRequests" => $joinRequests,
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

    public function approveRequest($requestId)
    {
        $token = Auth::user()->createToken("admin-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->put(config("app.url") . "/api/admin/join-requests/{$requestId}/approve");

        if ($response->successful()) {
            session()->flash("message", "Join request approved successfully.");
        } else {
            session()->flash("error", "Failed to approve join request.");
        }

        $this->render();
    }

    public function rejectRequest($requestId)
    {
        $token = Auth::user()->createToken("admin-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->put(config("app.url") . "/api/admin/join-requests/{$requestId}/reject");

        if ($response->successful()) {
            session()->flash("message", "Join request rejected successfully.");
        } else {
            session()->flash("error", "Failed to reject join request.");
        }

        $this->render();
    }
}

