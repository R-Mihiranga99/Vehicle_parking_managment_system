<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ParkingController extends Controller
{
    // Show dashboard
    public function index()
    {
        $activeParkings = Parking::with('category')
            ->where('status', 'active')
            ->orderBy('entry_time', 'desc')
            ->get();

        $categories = Category::all();

        return view('parkings.index', compact('activeParkings', 'categories'));
    }

    // Store new parking entry
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        Parking::create([
            'vehicle_number' => strtoupper($request->vehicle_number),
            'category_id' => $request->category_id,
            'entry_time' => Carbon::now(),
            'status' => 'active',
        ]);

        return redirect()->route('parkings.index')
            ->with('success', 'Vehicle checked in successfully!');
    }

    // Show edit form
    public function edit(Parking $parking)
    {
        if ($parking->status === 'completed') {
            return redirect()->route('parkings.index')
                ->with('error', 'Cannot edit completed parking.');
        }

        $categories = Category::all();
        return view('parkings.edit', compact('parking', 'categories'));
    }

    // Update parking
    public function update(Request $request, Parking $parking)
    {
        if ($parking->status === 'completed') {
            return redirect()->route('parkings.index')
                ->with('error', 'Cannot update completed parking.');
        }

        $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $parking->update([
            'vehicle_number' => strtoupper($request->vehicle_number),
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('parkings.index')
            ->with('success', 'Parking updated successfully!');
    }

    // Checkout vehicle
    public function checkout(Parking $parking)
    {
        if ($parking->status === 'completed') {
            return redirect()->route('parkings.index')
                ->with('error', 'Already checked out.');
        }

        $parking->exit_time = Carbon::now();
        $parking->total_amount = $parking->calculateAmount();
        $parking->status = 'completed';
        $parking->save();

        return redirect()->route('parkings.index')
            ->with('success', 'Vehicle checked out! Amount: $' . number_format($parking->total_amount, 2));
    }

    // Delete parking
    public function destroy(Parking $parking)
    {
        $parking->delete();

        return redirect()->route('parkings.index')
            ->with('success', 'Parking deleted successfully!');
    }

    // Show history
    public function history()
    {
        $completedParkings = Parking::with('category')
            ->where('status', 'completed')
            ->orderBy('exit_time', 'desc')
            ->paginate(20);

        return view('parkings.history', compact('completedParkings'));
    }
}
