@extends("layouts.app")

@section("content")
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Medical Booking System</h1>

    <div class="flex flex-col md:flex-row gap-4 mb-8">
        <input type="text" wire:model.live="search" placeholder="Search doctors..." class="flex-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select wire:model.live="department_id" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Departments</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
        </select>
    </div>

    <h2 class="text-2xl font-semibold mb-4">Doctors</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($doctors as $doctor)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-2">{{ $doctor->user->name }}</h3>
                <p class="text-gray-600 mb-1">Department: {{ $doctor->department->name }}</p>
                <p class="text-gray-600 mb-1">Clinic: {{ $doctor->clinic->name }}</p>
                <p class="text-gray-700 text-sm">{{ Str::limit($doctor->description, 100) }}</p>
                <a href="#" class="text-blue-500 hover:underline mt-4 block">View Profile</a>
            </div>
        @empty
            <p class="text-gray-600">No doctors found.</p>
        @endforelse
    </div>

    {{ $doctors->links() }}

    <h2 class="text-2xl font-semibold mb-4">Departments</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($departments as $department)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-2">{{ $department->name }}</h3>
                <p class="text-gray-600">Doctors: {{ $department->doctors_count }}</p>
                <p class="text-gray-600">Clinics: {{ $department->clinics_count }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="text-2xl font-semibold mb-4">Clinics</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($clinics as $clinic)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-2">{{ $clinic->name }}</h3>
                <p class="text-gray-600 mb-1">Address: {{ $clinic->address }}</p>
                <p class="text-gray-600">Phone: {{ $clinic->phone }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection


