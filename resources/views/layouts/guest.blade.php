<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EazyPack India') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Amaranth:wght@400;700&family=Snippet&family=Yantramanav:wght@300;400;500;700&display=swap" rel="stylesheet">
        
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'crm-green': '#6bc94f',
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                font-family: 'Yantramanav', sans-serif;
            }
            .font-amaranth {
                font-family: 'Amaranth', sans-serif;
            }
            .font-snippet {
                font-family: 'Snippet', sans-serif;
            }
            .font-yantramanav {
                font-family: 'Yantramanav', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans antialiased px-4" style="font-family: 'Yantramanav', sans-serif; background-color: #ffffff;">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
            <img src="{{ asset('images/logo.jpg') }}" alt="EazyPack India Logo" class="h-20 w-auto object-contain" onerror="this.onerror=null; this.src=''; this.style.display='none';">
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 shadow-lg overflow-hidden sm:rounded-lg" style="background-color: #ffffff; border: 2px solid #6bc94f;">
                {{ $slot }}
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
