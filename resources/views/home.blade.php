@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">
    <x-navigation />

    <!-- Main Content -->
    <main class="container mx-auto flex-1 py-10 px-4">
        
        <!-- Doctors Slider -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">أطباء مميزون</h2>
                <a href="/doctors" class="text-blue-600 hover:underline font-semibold">عرض الكل</a>
            </div>
            
            <div class="relative px-12">
                <!-- زر السهم الأيسر -->
                <button id="doctors-left" class="slider-arrow left-0">
                    <i class="fas fa-chevron-left text-lg"></i>
                </button>

                <!-- محتوى السلايدر -->
                <div id="doctors-slider-wrapper" class="overflow-hidden">
                    <div id="doctors-slider" class="flex transition-transform duration-500 ease-in-out gap-6">
                        
                        @foreach($doctors as $doctor)
                        <div class="card flex-shrink-0 w-80">
                            <div class="bg-white rounded-3xl shadow-lg overflow-visible relative flex flex-col" style="min-height: 520px;">
                                
                                <!-- الجزء العلوي الأزرق -->
                                <div class="bg-blue-600 h-40 rounded-t-3xl relative flex-shrink-0" style="border-bottom-left-radius: 50% 30%; border-bottom-right-radius: 50% 30%;">
                                    <!-- الصورة الشخصية -->
                                    <img src="{{ $doctor->user->avatar_url ?? '/images/doctor-avatar.png' }}" 
                                         class="w-32 h-32 rounded-full absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/4 border-4 border-white shadow-lg bg-white" 
                                         alt="صورة الدكتور {{ $doctor->user->name ?? '' }}">
                                </div>

                                <!-- محتوى البطاقة -->
                                <div class="text-center px-6 pt-16 pb-6 flex-grow flex flex-col">
                                    <!-- اسم الطبيب -->
                                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                                        د. {{ $doctor->user->name ?? 'اسم الطبيب' }}
                                    </h3>
                                    
                                    <!-- التخصص -->
                                    <p class="text-gray-500 text-sm mb-3">
                                        {{ $doctor->specialty->name ?? 'تخصص عام' }}
                                    </p>
                                    
                                    <!-- العنوان -->
                                    <p class="text-gray-400 text-sm mb-3 flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        {{ $doctor->address ?? 'الرياض، المملكة العربية السعودية' }}
                                    </p>
                                    
                                    <!-- التقييم -->
                                    <div class="flex items-center justify-center mb-6">
                                        <div class="flex text-yellow-400 mr-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= ($doctor->rating ?? 4))
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-gray-600 text-sm">({{ $doctor->rating ?? '4.5' }})</span>
                                    </div>
                                    
                                    <!-- الأزرار في الأسفل -->
                                    <div class="mt-auto grid grid-cols-2 gap-3">
                                        <a href="/doctors/{{ $doctor->id }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-2.5 px-4 rounded-lg font-semibold transition-colors duration-300 text-sm">
                                            عرض التفاصيل
                                        </a>
                                        <a href="/doctors/{{ $doctor->id }}/book" class="bg-blue-600 hover:bg-blue-700 text-white text-center py-2.5 px-4 rounded-lg font-semibold transition-colors duration-300 text-sm">
                                            حجز موعد
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>

                <!-- زر السهم الأيمن -->
                <button id="doctors-right" class="slider-arrow right-0">
                    <i class="fas fa-chevron-right text-lg"></i>
                </button>
                
                <!-- نقاط التنقل -->
                <div class="flex justify-center mt-6 gap-2" id="doctors-bullets"></div>
            </div>
        </div>

        <!-- Clinics Slider -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">عيادات مختارة</h2>
                <a href="/clinics" class="text-blue-600 hover:underline font-semibold">عرض الكل</a>
            </div>
            
            <div class="relative px-12">
                <button id="clinics-left" class="slider-arrow left-0">
                    <i class="fas fa-chevron-left text-lg"></i>
                </button>
                
                <div id="clinics-slider-wrapper" class="overflow-hidden">
                    <div id="clinics-slider" class="flex transition-transform duration-500 ease-in-out gap-6">
                        @foreach($clinics as $clinic)
                            <div class="card flex-shrink-0 w-80">
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col" style="min-height: 420px;">
                                    <img src="{{ $clinic->image_url ?? '/images/clinic-placeholder.jpg' }}" class="h-48 w-full object-cover flex-shrink-0" alt="صورة {{ $clinic->name ?? '' }}">
                                    <div class="p-6 flex-grow flex flex-col">
                                        <h3 class="font-bold text-xl text-gray-900 mb-2">{{ $clinic->name ?? '' }}</h3>
                                        <p class="text-base text-gray-500 mb-4">بإدارة د. {{ $clinic->doctor->user->name ?? '' }}</p>
                                        <div class="flex justify-center space-x-4 mb-6 text-gray-500">
                                            <a href="#" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white hover:bg-green-700 transition-colors">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white hover:bg-green-700 transition-colors">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white hover:bg-green-700 transition-colors">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        </div>
                                        <a href="/clinics/{{ $clinic->id }}" class="mt-auto block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-semibold transition">عرض التفاصيل</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <button id="clinics-right" class="slider-arrow right-0">
                    <i class="fas fa-chevron-right text-lg"></i>
                </button>
                <div class="flex justify-center mt-6 gap-2" id="clinics-bullets"></div>
            </div>
        </div>

        <!-- Departments Slider -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">الأقسام الطبية</h2>
                <a href="/departments" class="text-blue-600 hover:underline font-semibold">عرض الكل</a>
            </div>
            
            <div class="relative px-12">
                <button id="departments-left" class="slider-arrow left-0">
                    <i class="fas fa-chevron-left text-lg"></i>
                </button>
                
                <div id="departments-slider-wrapper" class="overflow-hidden">
                    <div id="departments-slider" class="flex transition-transform duration-500 ease-in-out gap-6">
                        @foreach($departments as $department)
                            <div class="card flex-shrink-0 w-80">
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col" style="min-height: 420px;">
                                    <img src="{{ $department->image_url ?? '/images/department-placeholder.jpg' }}" class="h-48 w-full object-cover flex-shrink-0" alt="صورة قسم {{ $department->name ?? '' }}">
                                    <div class="p-6 flex-grow flex flex-col">
                                        <h3 class="font-bold text-xl text-gray-900 mb-2">{{ $department->name ?? '' }}</h3>
                                        <p class="text-base text-gray-500 mb-4">عدد الأطباء: {{ $department->doctors_count ?? 0 }}</p>
                                        <div class="flex justify-center space-x-4 mb-6 text-gray-500">
                                            <a href="#" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white hover:bg-purple-700 transition-colors">
                                                <i class="fas fa-stethoscope"></i>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white hover:bg-purple-700 transition-colors">
                                                <i class="fas fa-user-md"></i>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white hover:bg-purple-700 transition-colors">
                                                <i class="fas fa-calendar-alt"></i>
                                            </a>
                                        </div>
                                        <a href="/departments/{{ $department->id }}" class="mt-auto block w-full bg-purple-600 hover:bg-purple-700 text-white text-center py-3 rounded-lg font-semibold transition">عرض القسم</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <button id="departments-right" class="slider-arrow right-0">
                    <i class="fas fa-chevron-right text-lg"></i>
                </button>
                <div class="flex justify-center mt-6 gap-2" id="departments-bullets"></div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-auto">
        <div class="container mx-auto py-8 px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-center md:text-right">
                    <span class="font-bold text-blue-700 text-lg">ميديكال كير</span>
                    <p class="text-gray-500">نظام حجز طبي متكامل لخدمتكم.</p>
                </div>
                <div class="flex gap-6">
                    <a href="/" class="text-gray-600 hover:text-blue-600">الرئيسية</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600">من نحن</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600">الخدمات</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600">تواصل معنا</a>
                </div>
            </div>
            <div class="text-center text-gray-400 mt-6 border-t pt-6">
                © {{ date('Y') }} ميديكال كير. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="/css/app-slider.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@endpush

@push('scripts')
<script src="/js/app-slider.js"></script>
@endpush