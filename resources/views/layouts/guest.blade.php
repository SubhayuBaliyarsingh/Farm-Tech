<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FarmTech MIS') }} - Secure Login</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <div class="min-h-screen flex">
        
        <!-- Left Side: Hero Image & Branding -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-farm-900 overflow-hidden items-center justify-center">
            <!-- Beautiful Agricultural Background -->
            <img src="https://images.unsplash.com/photo-1592982537447-6f29e1eb1c46?q=80&w=1470&auto=format&fit=crop" 
                 alt="Agriculture Farm" 
                 class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-overlay">
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-farm-950 via-farm-900/80 to-transparent"></div>
            
            <!-- Content -->
            <div class="relative z-10 px-12 text-center text-white">
                <div class="mb-8 inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-2xl">
                    <svg class="w-10 h-10 text-farm-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-extrabold tracking-tight mb-4 text-white">FarmTech MIS</h1>
                <p class="text-lg text-farm-100/90 max-w-md mx-auto leading-relaxed">
                    Empowering farmers and agricultural officers with real-time data, scheme management, and actionable analytics.
                </p>
                
                <div class="mt-12 flex items-center justify-center gap-4 text-sm font-medium text-farm-200">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-5 h-5 text-farm-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Secure Access
                    </div>
                    <div class="w-1.5 h-1.5 rounded-full bg-farm-500"></div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-5 h-5 text-farm-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Data Driven
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Auth Form -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12 relative bg-white">
            <!-- Mobile Logo -->
            <div class="lg:hidden mb-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-farm-600 shadow-lg mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">FarmTech MIS</h1>
            </div>

            <!-- Form Container -->
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
            
            <p class="absolute bottom-6 text-xs text-gray-400 text-center">
                &copy; {{ date('Y') }} FarmTech MIS. All rights reserved.
            </p>
        </div>
        
    </div>
</body>
</html>
