<?php

// app/Http/Controllers/AdminDashboardController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $token = session('api_token');
        $apiUrl = request()->getSchemeAndHttpHost() . '/api/admin/dashboard';
        $response = Http::withToken($token)
            ->acceptJson()
            ->get($apiUrl);

        $data = $response->json('data') ?? [];

        // تمرير جميع الإحصائيات المطلوبة للواجهة
        return view('admin.dashboard', [
            'totalClinics' => $data['total_clinics'] ?? 0,
            'totalDoctors' => $data['total_doctors'] ?? 0,
            'totalPatients' => $data['total_patients'] ?? 0,
            'totalSecretaries' => $data['total_secretaries'] ?? 0,
            'totalJoinRequests' => $data['total_join_requests'] ?? 0,
            'avgDoctorRating' => $data['avg_doctor_rating'] ?? 0,
            'totalUsers' => $data['total_users'] ?? 0,
            // أضف أي إحصائيات أخرى هنا حسب الحاجة
        ]);
    }
}

?>