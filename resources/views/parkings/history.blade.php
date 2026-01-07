@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Parking History</h2>

    @if($completedParkings->isEmpty())
        <div class="text-center py-8 text-gray-500">
            <p class="text-lg">No completed parking records</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vehicle</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entry</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($completedParkings as $parking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $parking->vehicle_number }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $parking->category->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-sm">
                                {{ $parking->entry_time->format('M d, h:i A') }}
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-sm">
                                {{ $parking->exit_time->format('M d, h:i A') }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ number_format($parking->calculateDuration(), 1) }} hrs
                            </td>
                            <td class="px-4 py-3 font-bold text-green-600">
                                ${{ number_format($parking->total_amount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $completedParkings->links() }}
        </div>
    @endif
</div>
@endsection
