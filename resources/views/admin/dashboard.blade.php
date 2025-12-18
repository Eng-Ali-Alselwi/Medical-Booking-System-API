{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-72 bg-gradient-to-b from-blue-700 to-blue-500 text-white flex flex-col fixed h-full z-20 shadow-lg">
        <div class="flex flex-col items-center py-8 border-b border-blue-400">
            <div class="bg-white text-blue-700 font-bold rounded-full h-16 w-16 flex items-center justify-center text-2xl mb-2 border-4 border-blue-200">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <span class="font-bold text-lg mt-2">{{ Auth::user()->name }}</span>
            <span class="text-xs text-blue-100">مدير النظام</span>
        </div>
        <nav class="flex-1 mt-6">
            <ul class="space-y-2 px-6">
                <li><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">dashboard</span> لوحة التحكم</a></li>
                <li><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">groups</span> إدارة المستخدمين</a></li>
                <li><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">person_add</span> إضافة مستخدم</a></li>
                <li><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">cloud_upload</span> رفع الملفات</a></li>
                <li><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">bar_chart</span> التقارير</a></li>
                <li class="mt-8"><a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-blue-600 transition"><span class="material-icons">logout</span> تسجيل الخروج</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-72 p-8">
        <!-- Top Bar -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">لوحة التحكم</h1>
                <p class="text-gray-500 mt-1">مرحباً بك في نظام إدارة الحسابات</p>
            </div>
            <div class="flex items-center gap-4">
                <img src="/images/admin-avatar.png" class="h-12 w-12 rounded-full border-2 border-blue-300" alt="Admin">
                <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6 mb-8">
            <!-- Notifications Card -->
            <div class="bg-white rounded-xl shadow p-6 flex flex-col justify-between">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-lg">الإشعارات</span>
                    <span class="text-xs text-gray-400">آخر التحديثات والتنبيهات</span>
                </div>
                <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                    <span class="material-icons text-5xl mb-2">notifications_none</span>
                    <span>لا توجد إشعارات جديدة</span>
                </div>
                <div class="text-xs text-right text-gray-400 mt-2">0 جديد</div>
            </div>
            <!-- Tasks Card -->
            <div class="bg-white rounded-xl shadow p-6 flex flex-col justify-between">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-lg">المهام</span>
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-1 rounded-lg text-sm font-bold flex items-center gap-1"><span class="material-icons text-base">add</span> إضافة مهمة</button>
                </div>
                <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                    <span class="material-icons text-5xl mb-2">assignment_turned_in</span>
                    <span>لا توجد مهام لعرضها</span>
                </div>
                <div class="text-xs text-right text-gray-400 mt-2">انقر على "إضافة مهمة" لإنشاء مهمة جديدة</div>
            </div>
            <!-- Time & Status Card -->
            <div class="bg-white rounded-xl shadow p-6 flex flex-col justify-between">
                <div class="font-bold text-lg mb-2">الوقت والتاريخ</div>
                <div class="flex-1 flex flex-col items-center justify-center">
                    <div class="bg-blue-500 text-white rounded-lg px-6 py-4 text-3xl font-mono mb-2">{{ now()->format('H:i:s') }}</div>
                    <div class="text-gray-500 text-sm mb-2">{{ now()->translatedFormat('l d F Y') }}</div>
                    <div class="flex gap-2">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">الحالة: متصل</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">اليوم: {{ now()->translatedFormat('l') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow p-6 flex flex-col md:flex-row gap-4 items-center justify-between mb-8">
            <div class="flex flex-1 gap-4 justify-center md:justify-start">
                <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-bold flex items-center gap-2"><span class="material-icons">bar_chart</span> عرض التقارير</button>
                <button class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2 rounded-lg font-bold flex items-center gap-2"><span class="material-icons">cloud_upload</span> رفع ملفات</button>
                <button class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-bold flex items-center gap-2"><span class="material-icons">groups</span> إدارة المستخدمين</button>
                <button class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-bold flex items-center gap-2"><span class="material-icons">person_add</span> إضافة مستخدم جديد</button>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $totalClinics }}</div>
                <div class="text-gray-600 font-semibold">العيادات النشطة</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">{{ $totalDoctors }}</div>
                <div class="text-gray-600 font-semibold">الأطباء</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">{{ $totalPatients }}</div>
                <div class="text-gray-600 font-semibold">المرضى</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-yellow-600 mb-2">{{ $totalSecretaries }}</div>
                <div class="text-gray-600 font-semibold">السكرتيرات</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-pink-600 mb-2">{{ $totalJoinRequests }}</div>
                <div class="text-gray-600 font-semibold">طلبات الانضمام المعلقة</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-indigo-600 mb-2">{{ $avgDoctorRating }}</div>
                <div class="text-gray-600 font-semibold">متوسط تقييمات الأطباء</div>
            </div>
            <div class="bg-white rounded-xl shadow p-6 text-center">
                <div class="text-3xl font-bold text-gray-800 mb-2">{{ $totalUsers }}</div>
                <div class="text-gray-600 font-semibold">إجمالي المستخدمين</div>
            </div>
        </div>
    </main>
</div>
<!-- Google Material Icons CDN -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endsection