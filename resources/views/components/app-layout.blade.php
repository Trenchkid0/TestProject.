<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-100">

   
    <nav class="fixed top-6 left-1/2 z-50 -translate-x-1/2">
        <div class="flex items-center gap-6 px-6 py-3 bg-black rounded-full shadow-lg">
           
            <ul class="flex items-center gap-6 text-sm text-white">
                <li>
                    <a href="{{ route('form') }}" class="hover:text-gray-300 transition">
                        Form
                    </a>
                </li>
                <li>
                    <a href="{{ route('subscribes') }}" class="hover:text-gray-300 transition">
                        Subscribes
                    </a>
                </li>
              
            </ul>



        </div>
    </nav>

    
    <main class="pt-32 px-6">
        {{ $slot }}
    </main>

</body>
</html>
