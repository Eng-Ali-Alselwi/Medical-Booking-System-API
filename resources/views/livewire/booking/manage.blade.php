<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Booking Management</h1>

    @if (session()->has("message"))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session("message") }}</span>
        </div>
    @endif

    @if (session()->has("error"))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session("error") }}</span>
        </div>
    @endif

    <div class="flex flex-col md:flex-row gap-4 mb-8">
        <input type="text" wire:model.live="search" placeholder="Search bookings..." class="flex-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select wire:model.live="status" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="treated">Treated</option>
            <option value="canceled">Canceled</option>
        </select>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Booking ID</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient Name</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Doctor Name</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date & Time</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings["data"] ?? [] as $booking)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $booking["id"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $booking["patient"]["name"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $booking["doctor"]["name"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $booking["booking_date"] }} {{ $booking["booking_time"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 opacity-50 rounded-full {{ [
                                    "pending" => "bg-yellow-200",
                                    "confirmed" => "bg-green-200",
                                    "treated" => "bg-blue-200",
                                    "canceled" => "bg-red-200",
                                ][$booking["status"]] ?? "bg-gray-200" }}"></span>
                                <span class="relative">{{ ucfirst($booking["status"]) }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            @if(in_array($booking["status"], ["pending", "confirmed"])) {{-- Only allow status change for pending/confirmed --}}
                                <select wire:change="updateBookingStatus({{ $booking["id"] }}, $event.target.value)" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Change Status</option>
                                    @if($booking["status"] == "pending")
                                        <option value="confirmed">Confirm</option>
                                        <option value="canceled">Cancel</option>
                                    @elseif($booking["status"] == "confirmed")
                                        <option value="treated">Treat</option>
                                        <option value="canceled">Cancel</option>
                                    @endif
                                </select>
                            @else
                                <span class="text-gray-500">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings["links"] ?? null }}
    </div>
</div>

