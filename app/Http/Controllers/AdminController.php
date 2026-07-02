<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // View ALL appointments from ALL users
    public function index(Request $request)
    {
        // Start the query
        $query = Appointment::with('user');

        // Search by client name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Swap ->get() for ->paginate() and preserve search filters across pages
        $appointments = $query->orderBy('start_time', 'asc')
                              ->paginate(10)
                              ->appends($request->query());

        return view('admin.dashboard', compact('appointments'));
    }

    // Mark an appointment as 'completed'
    public function complete(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'completed'
        ]);

        return back()->with('success', 'Appointment marked as completed!');
    }

    // Cancel an appointment on behalf of a user
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Appointment cancelled successfully.');
    }
}