@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Total Users</h2>
            <p class="text-4xl font-bold text-blue-600">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Total Doctors</h2>
            <p class="text-4xl font-bold text-green-600">{{ $totalDoctors }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Total Patients</h2>
            <p class="text-4xl font-bold text-purple-600">{{ $totalPatients }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Total Secretaries</h2>
            <p class="text-4xl font-bold text-yellow-600">{{ $totalSecretaries }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Total Admins</h2>
            <p class="text-4xl font-bold text-red-600">{{ $totalAdmins }}</p>
        </div>
    </div>
</div>
@endsection

