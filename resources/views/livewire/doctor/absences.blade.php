<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Absence Management</h1>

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

    <form wire:submit.prevent="createAbsence" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-8">
        <h2 class="text-2xl font-semibold mb-4">Add New Absence</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="start_date" class="block text-gray-700 text-sm font-bold mb-2">Start Date:</label>
                <input type="date" id="start_date" wire:model="start_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @error("start_date") <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="end_date" class="block text-gray-700 text-sm font-bold mb-2">End Date:</label>
                <input type="date" id="end_date" wire:model="end_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @error("end_date") <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-6">
            <label for="reason" class="block text-gray-700 text-sm font-bold mb-2">Reason (Optional):</label>
            <textarea id="reason" wire:model="reason" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            @error("reason") <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
        </div>
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Add Absence
            </button>
        </div>
    </form>

    <h2 class="text-2xl font-semibold mb-4">Existing Absences</h2>
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Start Date</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">End Date</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Reason</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences["data"] ?? [] as $absence)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $absence["id"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $absence["start_date"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $absence["end_date"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $absence["reason"] ?? "N/A" }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button wire:click="deleteAbsence({{ $absence["id"] }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded text-xs">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">No absences recorded.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $absences["links"] ?? null }}
    </div>
</div>

