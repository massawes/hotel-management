<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto">
        <header class="flex justify-between items-center mb-8 border-b border-gray-800 pb-4">
            <h1 class="text-3xl font-bold tracking-tight text-white">Hostel Management Portal</h1>
            <span class="bg-blue-600/20 text-blue-400 px-4 py-1.5 rounded-full text-sm font-semibold border border-blue-500/30">
                Logged in: {{ Auth::user()->name ?? 'Student' }}
            </span>
        </header>

        @if(session('success'))
            <div class="bg-green-900/30 border border-green-500/50 text-green-400 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-900/30 border border-red-500/50 text-red-400 p-4 rounded-lg mb-6">
                {{ session('error') }}
            </div>
        @endif

        <section class="mb-12">
            <h2 class="text-xl font-semibold mb-4 text-gray-300">My Allocations</h2>
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-700/50 text-gray-400 text-sm uppercase">
                            <th class="p-4">Room No</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Start Date</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($myAllocations as $allocation)
                            <tr>
                                <td class="p-4 font-medium text-white">{{ $allocation->room->room_number }}</td>
                                <td class="p-4">{{ $allocation->room->type }}</td>
                                <td class="p-4">{{ $allocation->start_date }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-green-950 text-green-400 border border-green-800">
                                        {{ $allocation->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">You currently have no room allocations.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-4 text-gray-300">Available Rooms</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($rooms as $room)
                    <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 hover:border-gray-600 transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-white">Room {{ $room->room_number }}</h3>
                                <span class="text-xs bg-gray-700 px-2 py-1 rounded text-gray-300">{{ $room->type }}</span>
                            </div>
                            <p class="text-sm text-gray-400 mb-1">Available Beds: <span class="text-white font-semibold">{{ $room->available_beds }} / {{ $room->capacity }}</span></p>
                            <p class="text-sm text-gray-400 mb-4">Price: <span class="text-emerald-400 font-semibold">TSh {{ number_format($room->price_per_semester) }}</span></p>
                        </div>
                        
                        <form action="{{ route('hostel.allocate') }}" method="POST">
                            @csrf
                            xgf
                            
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            <input type="hidden" name="start_date" value="{{ date('Y-m-d') }}">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors cursor-pointer">
                                Book Bed Now
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

</body>
</html>