<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class WebLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // في بيئة التطوير (local) استخدم Auth::attempt مباشرة
        if (app()->environment('local')) {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();
                // تحقق من الدور ووجه المستخدم
                if ($user->role === 'admin') {
                    return redirect('/admin/dashboard');
                }
                return redirect('/');
            }
            return back()->withErrors([
                'email' => 'بيانات الدخول غير صحيحة أو الحساب غير مفعل.',
            ])->withInput();
        }

        // في بيئة الإنتاج استخدم الـ API
        $apiUrl = request()->getSchemeAndHttpHost() . '/api/login';
        $response = Http::acceptJson()->post($apiUrl, [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful() && $response->json('data.token')) {
            session(['api_token' => $response->json('data.token')]);
            $user = $response->json('data.user');
            if ($user && isset($user['role']) && $user['role'] === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'بيانات الدخول غير صحيحة أو الحساب غير مفعل.',
        ])->withInput();
    }
} 