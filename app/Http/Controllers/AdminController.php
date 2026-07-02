<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // View ALL appointments from ALL users
    public function index(Request $request)
    {
        // 1. Automatically flag ANY appointment that has passed its end time as 'overdue'
        \App\Models\Appointment::where('status', 'confirmed')
            ->where('end_time', '<', \Carbon\Carbon::now())
            ->update(['status' => 'overdue']);

        // 2. Start the query
        $query = \App\Models\Appointment::with('user');

        // Search by client name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status (This will now seamlessly catch the 'overdue' request!)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Paginate and preserve search filters across pages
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