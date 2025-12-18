<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">File Upload</h1>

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

    <form wire:submit.prevent="uploadFile" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="fileType" class="block text-gray-700 text-sm font-bold mb-2">File Type:</label>
            <select id="fileType" wire:model="fileType" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">Select File Type</option>
                <option value="doctor_profile">Doctor Profile Image</option>
                <option value="clinic_logo">Clinic Logo</option>
            </select>
            @error("fileType") <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Select File:</label>
            <input type="file" id="file" wire:model="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            @error("file") <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Upload File
            </button>
        </div>
    </form>
</div>

