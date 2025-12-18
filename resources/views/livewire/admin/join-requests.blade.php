<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Doctor Join Requests</h1>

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
        <input type="text" wire:model.live="search" placeholder="Search requests..." class="flex-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select wire:model.live="status" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Request ID</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Doctor Name</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Department</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($joinRequests["data"] ?? [] as $request)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $request["id"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $request["user"]["name"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $request["user"]["email"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $request["department"]["name"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 opacity-50 rounded-full {{ [
                                    "pending" => "bg-yellow-200",
                                    "approved" => "bg-green-200",
                                    "rejected" => "bg-red-200",
                                ][$request["status"]] ?? "bg-gray-200" }}"></span>
                                <span class="relative">{{ ucfirst($request["status"]) }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            @if($request["status"] == "pending")
                                <button wire:click="approveRequest({{ $request["id"] }})" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-xs">Approve</button>
                                <button wire:click="rejectRequest({{ $request["id"] }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs ml-2">Reject</button>
                            @else
                                <span class="text-gray-500">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">No join requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $joinRequests["links"] ?? null }}
    </div>
</div>

