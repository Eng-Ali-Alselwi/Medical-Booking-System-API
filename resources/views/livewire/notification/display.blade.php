<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Notifications</h1>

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

    <div class="flex justify-end mb-4">
        <button wire:click="markAllAsRead" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Mark All as Read
        </button>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Message</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications["data"] ?? [] as $notification)
                    <tr class="{{ $notification["read_at"] ? "bg-gray-50" : "bg-white" }}">
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">{{ $notification["type"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">{{ $notification["data"]["message"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">{{ \Carbon\Carbon::parse($notification["created_at"])->format("Y-m-d H:i") }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 opacity-50 rounded-full {{ $notification["read_at"] ? "bg-gray-200" : "bg-blue-200" }}"></span>
                                <span class="relative">{{ $notification["read_at"] ? "Read" : "Unread" }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 text-sm">
                            @if(!$notification["read_at"])
                                <button wire:click="markAsRead("{{ $notification["id"] }}")" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded text-xs">Mark as Read</button>
                            @else
                                <span class="text-gray-500">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 border-b border-gray-200 text-sm text-center text-gray-600">No notifications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $notifications["links"] ?? null }}
    </div>
</div>

