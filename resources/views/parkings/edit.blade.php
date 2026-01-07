@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Parking Record</h2>
            <a href="{{ route('parkings.index') }}"
               class="text-blue-600 hover:text-blue-800">
                ← Back to Dashboard
            </a>
        </div>

        <form action="{{ route('parkings.update', $parking) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Vehicle Number
                </label>
                <input type="text"
                       name="vehicle_number"
                       value="{{ old('vehicle_number', $parking->vehicle_number) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                                {{ $parking->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} - ${{ number_format($category->hourly_rate, 2) }}/hr
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Entry Time
                </label>
                <input type="text"
                       value="{{ $parking->entry_time->format('M d, Y h:i A') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100"
                       disabled>
            </div>

            <div class="flex space-x-3">
                <button type="submit"
                        class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Update Record
                </button>
                <a href="{{ route('parkings.index') }}"
                   class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
