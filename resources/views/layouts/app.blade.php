<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Flatpickr CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Flatpickr JS -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- FullCalendar JS -->
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    </head>
    
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- SweetAlert2 Global Logic -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Find all forms with the 'cancel-form' class
                const cancelForms = document.querySelectorAll('.cancel-form');
                
                cancelForms.forEach(form => {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault(); // Stop the form from submitting immediately
                        
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "This appointment will be cancelled immediately.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc2626', // Tailwind Red-600
                            cancelButtonColor: '#6b7280', // Tailwind Gray-500
                            confirmButtonText: 'Yes, cancel it!',
                            cancelButtonText: 'Nevermind'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit(); // If they click yes, submit the form!
                            }
                        });
                    });
                });
            });
        </script>
    </body>
</html>