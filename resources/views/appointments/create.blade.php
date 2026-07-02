<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book an Appointment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('appointments.store') }}" method="POST" class="space-y-6">
                    @csrf 

                    <!-- Start Date & Time -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="text" name="start_date" required class="datepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Select Date">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Time</label>
                            <input type="text" name="start_time" required class="timepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Select Time">
                        </div>
                    </div>

                    <!-- End Date & Time -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="text" name="end_date" required class="datepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Select Date">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Time</label>
                            <input type="text" name="end_time" required class="timepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Select Time">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                        Confirm Booking
                    </button>
                </form>

            </div>
        </div>
    </div>

    <!-- Flatpickr Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Date inputs (blocks past dates)
            flatpickr(".datepicker", {
                minDate: "today",
                dateFormat: "Y-m-d",
            });

            // Initialize Time inputs (time only, 12-hour AM/PM format)
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K", // <--- CHANGED THIS LINE
                time_24hr: false 
            });
        });
    </script>
</x-app-layout>