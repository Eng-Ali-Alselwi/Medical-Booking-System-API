@extends('layouts.app')

@section('content')
<div class="min-h-screen h-screen flex flex-col items-center justify-center bg-gray-100 overflow-hidden">
    <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-700">تسجيل الدخول</h2>
        @if ($errors->any())
            <div class="mb-4 text-red-600 text-center">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 text-right font-semibold">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 text-right">
            </div>
            <div class="mb-6">
                <label class="block mb-1 text-right font-semibold">كلمة المرور</label>
                <input type="password" name="password" required
                    class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 text-right">
            </div>
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition font-bold">
                دخول
            </button>
        </form>
    </div>
</div>
@endsection 