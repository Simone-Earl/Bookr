<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // 1. Show the user's dashboard with their appointments
    public function index()
{
    // 1. Automatically update overdue appointments first (like we did earlier)
    Appointment::where('user_id', auth()->id())
        ->where('status', 'confirmed')
        ->where('end_time', '<', \Carbon\Carbon::now())
        ->update(['status' => 'overdue']);

    // 2. Fetch with pagination (let's use 5 per page so you can test it easily)
    $appointments = Appointment::where('user_id', auth()->id())
        ->orderBy('start_time', 'asc') // Orders by date
        ->paginate(5); 

    return view('dashboard', compact('appointments'));
}
    // 2. Show the booking form with generated time slots
    public function create()
    {
        return view('appointments.create'); // No $timeSlots needed!
    }

    // 3. Process the booking form
    public function store(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'start_time' => 'required',
        'end_date'   => 'required|date|after_or_equal:start_date',
        'end_time'   => 'required',
    ]);

    // Combine strings into full timestamps
    $start = Carbon::parse($request->start_date . ' ' . $request->start_time);
    $end   = Carbon::parse($request->end_date . ' ' . $request->end_time);

    // Validate that the end is actually after the start
    if ($end->lessThanOrEqualTo($start)) {
        return back()->withErrors(['error' => 'End time must be after start time.']);
    }

    // Check for overlaps (logic remains the same)
    $isBooked = Appointment::where(function ($query) use ($start, $end) {
        $query->where('start_time', '<', $end)
              ->where('end_time', '>', $start);
    })->exists();

    if ($isBooked) {
        return back()->withErrors(['error' => 'That time slot is already booked.']);
    }

    Appointment::create([
        'user_id'    => auth()->id(),
        'start_time' => $start,
        'end_time'   => $end,
        'status'     => 'confirmed',
    ]);

    return redirect()->route('dashboard')->with('success', 'Appointment booked!');
}

    // 4. Cancel/Delete an appointment
    public function destroy(Appointment $appointment)
    {
        // SECURITY: Make sure the logged-in user actually owns this appointment!
        if ($appointment->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete it from the database
        $appointment->delete();

        // Send them back to the dashboard with a success message
        return redirect()->route('dashboard')->with('success', 'Appointment cancelled successfully.');
    }
    
    // Show the form
public function showExtendForm(Appointment $appointment)
{
    return view('appointments.extend', compact('appointment'));
}

// Handle the update
public function extend(Request $request, Appointment $appointment)
{
    // Prevent extension if the appointment is already overdue
    if ($appointment->status === 'overdue') {
        return back()->withErrors(['error' => 'You cannot extend an appointment that is already overdue.']);
    }

    $request->validate([
        'new_end_date' => 'required|date',
        'new_end_time' => 'required',
    ]);

    $newEnd = Carbon::parse($request->new_end_date . ' ' . $request->new_end_time);

    if ($newEnd->lessThan($appointment->start_time)) {
        return back()->withErrors(['error' => 'The end date/time cannot be before the start date/time.']);
    }

    $appointment->update(['end_time' => $newEnd]);

    return redirect()->route('dashboard')->with('success', 'Appointment extended successfully!');
}

    public function calendar()
{
    // Fetch only the logged-in user's appointments
    $appointments = \App\Models\Appointment::where('user_id', auth()->id())->get();
    
    // Format them for FullCalendar
    $events = $appointments->map(function ($appointment) {
        return [
            'title' => 'Appointment (' . ucfirst($appointment->status) . ')',
            'start' => $appointment->start_time,
            'end' => $appointment->end_time,
            'color' => $appointment->status === 'completed' ? '#10B981' : 
                      ($appointment->status === 'overdue' ? '#EF4444' : '#3B82F6'),
            'url' => route('dashboard') // Clicking the event takes them to their dashboard
        ];
    });

    return view('calendar', compact('events'));
}
}