<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Patient Dashboard</h1>

    @if($user)
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Welcome, {{ $user["name"] }}!</h2>
            <p class="text-gray-700">Email: {{ $user["email"] }}</p>
            <p class="text-gray-700">Phone: {{ $user["phone"] }}</p>
        </div>

        <h2 class="text-2xl font-semibold mb-4">Booking Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Total Bookings</h3>
                <p class="text-4xl font-bold text-blue-600">{{ $stats["total_bookings"] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Pending Bookings</h3>
                <p class="text-4xl font-bold text-yellow-600">{{ $stats["pending_bookings"] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Confirmed Bookings</h3>
                <p class="text-4xl font-bold text-green-600">{{ $stats["confirmed_bookings"] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Treated Bookings</h3>
                <p class="text-4xl font-bold text-purple-600">{{ $stats["treated_bookings"] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Canceled Bookings</h3>
                <p class="text-4xl font-bold text-red-600">{{ $stats["canceled_bookings"] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Unread Notifications</h3>
                <p class="text-4xl font-bold text-orange-600">{{ $stats["unread_notifications"] }}</p>
            </div>
        </div>
    @else
        <p class="text-center text-gray-600">Patient profile not found or an error occurred.</p>
    @endif
</div>

