<nav class="bg-white shadow-sm sticky top-0 z-30">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-2">
            <img src="/images/logo.png" alt="Logo" class="h-12 w-12 object-contain rounded-full">
        </a>
        <!-- Main Navigation -->
        <div class="hidden lg:flex items-center gap-6">
            <a href="/doctors" class="text-gray-700 hover:text-blue-600 font-semibold transition">الأطباء</a>
            <a href="/clinics" class="text-gray-700 hover:text-blue-600 font-semibold transition">العيادات الطبية</a>
            <a href="/departments" class="text-gray-700 hover:text-blue-600 font-semibold transition">الأقسام</a>
            <div class="relative group">
                <button class="text-gray-700 hover:text-blue-600 font-semibold transition flex items-center gap-1">أخرى <span class="material-icons text-base">expand_more</span></button>
                <div class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-40">
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">عن الموقع</a>
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">الخدمات</a>
                    <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">تواصل معنا</a>
                </div>
            </div>
        </div>
        <!-- Search & Auth -->
        <div class="flex items-center gap-4">
            <form action="/search" method="GET" class="hidden md:flex items-center gap-2 bg-gray-100 rounded-full px-3 py-1.5">
                <button type="submit" class="text-gray-500 hover:text-blue-600"><span class="material-icons">search</span></button>
                <input type="text" name="q" placeholder="ابحث..." class="bg-transparent focus:outline-none text-sm w-32">
            </form>
            @auth
                <div class="flex items-center gap-4">
                    <a href="/notifications" class="relative">
                        <span class="material-icons text-2xl text-gray-600 hover:text-blue-600">notifications</span>
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5">3</span>
                    </a>
                    <div class="relative group">
                        <button class="flex items-center gap-2">
                            <img src="{{ Auth::user()->avatar_url ?? '/images/user-avatar.png' }}" class="h-9 w-9 rounded-full border-2 border-blue-300" alt="User">
                            <span class="hidden lg:block font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                        </button>
                        <div class="absolute left-0 mt-2 w-40 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-40">
                            <a href="/profile" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">الملف الشخصي</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-right block px-4 py-2 text-red-600 hover:bg-red-50">تسجيل الخروج</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="/login" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-bold transition">تسجيل الدخول</a>
                <button onclick="openRegisterModal()" class="hidden sm:block bg-gray-200 hover:bg-blue-100 text-blue-700 px-5 py-2 rounded-lg font-bold transition">إنشاء حساب</button>
            @endauth
        </div>
    </div>
</nav> 