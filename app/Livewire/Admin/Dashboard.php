<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class Dashboard extends Component
{
    public $totalUsers;
    public $totalDoctors;
    public $totalPatients;
    public $totalSecretaries;
    public $totalAdmins;

    public function mount()
    {
        if (app()->environment('local')) {
            // استخدم Eloquent مباشرة في بيئة التطوير
            $this->totalUsers = \App\Models\User::count();
            $this->totalDoctors = \App\Models\User::where('role', 'doctor')->count();
            $this->totalPatients = \App\Models\User::where('role', 'patient')->count();
            $this->totalSecretaries = \App\Models\User::where('role', 'secretary')->count();
            $this->totalAdmins = \App\Models\User::where('role', 'admin')->count();
        } else {
            // في الإنتاج استخدم الـ API
            $token = session('api_token');
            $apiUrl = request()->getSchemeAndHttpHost() . '/api/admin/dashboard';
            $response = \Illuminate\Support\Facades\Http::withToken($token)
                ->acceptJson()
                ->get($apiUrl);

            $data = $response->json('data') ?? [];
            $this->totalUsers = $data['total_users'] ?? 0;
            $this->totalDoctors = $data['total_doctors'] ?? 0;
            $this->totalPatients = $data['total_patients'] ?? 0;
            $this->totalSecretaries = $data['total_secretaries'] ?? 0;
            $this->totalAdmins = $data['total_admins'] ?? 0;
        }
    }

    public function render()
    {
        return view('livewire.admin.dashboard')->layout('layouts.app');
    }
}

