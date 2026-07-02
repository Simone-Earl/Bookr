<x-app-layout>
    <div class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">Extend Appointment</h2>

            <!-- Warning block for errors -->
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <p class="mb-4 text-sm text-gray-600">
                Original End: {{ \Carbon\Carbon::parse($appointment->end_time)->format('F j, Y g:i A') }}
            </p>
            
            <form action="{{ route('appointments.extend', $appointment->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                
                <div>
                    <label class="block text-sm">New End Date</label>
                    <input type="date" name="new_end_date" class="w-full border rounded p-2" required>
                </div>
                
                <div>
                    <label class="block text-sm">New End Time</label>
                    <input type="time" name="new_end_time" class="w-full border rounded p-2" required>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                    Confirm Extension
                </button>
            </form>
        </div>
    </div>
</x-app-layout>