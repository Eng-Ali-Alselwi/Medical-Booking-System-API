<?php

namespace App\Livewire\Notification;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class Display extends Component
{
    use WithPagination;

    public $perPage = 10;

    public function render()
    {
        $user = Auth::user();
        $token = $user->createToken("notification-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->get(config("app.url") . "/api/notifications", [
            "per_page" => $this->perPage,
        ]);

        $notifications = [];
        if ($response->successful()) {
            $notifications = $response->json();
        }

        return view("livewire.notification.display", [
            "notifications" => $notifications,
        ]);
    }

    public function markAsRead($notificationId)
    {
        $user = Auth::user();
        $token = $user->createToken("notification-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->put(config("app.url") . "/api/notifications/{$notificationId}/read");

        if ($response->successful()) {
            session()->flash("message", "Notification marked as read.");
        } else {
            session()->flash("error", "Failed to mark notification as read.");
        }

        $this->render();
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $token = $user->createToken("notification-token")->plainTextToken;
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $token,
        ])->put(config("app.url") . "/api/notifications/mark-all-as-read");

        if ($response->successful()) {
            session()->flash("message", "All notifications marked as read.");
        } else {
            session()->flash("error", "Failed to mark all notifications as read.");
        }

        $this->render();
    }
}

