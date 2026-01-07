@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Check-in Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Vehicle Check-in</h2>

            <form action="{{ route('parkings.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Vehicle Number
                    </label>
                    <input type="text"
                           name="vehicle_number"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="ABC-1234"
                           required>
                    @error('vehicle_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Vehicle Category
                    </label>
                    <select name="category_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }} - ${{ number_format($category->hourly_rate, 2) }}/hr
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Check-in Vehicle
                </button>
            </form>
        </div>

        <!-- Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="text-lg font-bold mb-3 text-gray-800">Statistics</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Active Vehicles:</span>
                    <span class="font-bold text-blue-600">{{ $activeParkings->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Parkings List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Active Parkings</h2>

            @if($activeParkings->isEmpty())
                <div class="text-center py-8 text-gray-500">
                    <p class="text-lg">No vehicles currently parked</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vehicle</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entry Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($activeParkings as $parking)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">
                                        {{ $parking->vehicle_number }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $parking->category->name }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $parking->entry_time->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $parking->entry_time->diffForHumans() }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        ${{ number_format($parking->category->hourly_rate, 2) }}/hr
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex space-x-2">
                                            <form action="{{ route('parkings.checkout', $parking) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 transition"
                                                        onclick="return confirm('Check out this vehicle?')">
                                                    Check-out
                                                </button>
                                            </form>

                                            <a href="{{ route('parkings.edit', $parking) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('parkings.destroy', $parking) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition"
                                                        onclick="return confirm('Delete this record?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
