<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EazypackIndia') }}</title>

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
    <body class="font-sans antialiased" style="font-family: 'Yantramanav', sans-serif; background-color: #ffffff;">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="shadow-sm border-b" style="background-color: #ffffff; border-color: #6bc94f;">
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
        @stack('scripts')
    </body>
</html>
