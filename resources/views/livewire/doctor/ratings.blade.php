<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold text-center mb-8">Doctor Ratings</h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Rating ID</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient Name</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Score</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Comment</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings["data"] ?? [] as $rating)
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $rating["id"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $rating["patient"]["name"] }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $rating["score"] }} / 5</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ $rating["comment"] ?? "N/A" }}</td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">{{ \Carbon\Carbon::parse($rating["created_at"])->format("Y-m-d") }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">No ratings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $ratings["links"] ?? null }}
    </div>
</div>

