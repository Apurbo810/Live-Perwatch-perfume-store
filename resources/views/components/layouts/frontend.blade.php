    {{-- resources/views/layouts/frontend.blade.php --}}
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Live Perwatch' }}</title>

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">

        <!-- TailwindCSS (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-poppins bg-white text-gray-900">

        {{-- GLOBAL NAVBAR --}}
        @include('partials.navbar')

        {{-- MAIN CONTENT --}}
        <main>
            {{ $slot }}
        </main>

        {{-- GLOBAL FOOTER --}}
        @include('partials.footer')

    </body>
    </html>
