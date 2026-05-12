<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Judicial e-Portal | Pre-Trial Management</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
        <style>
            .glass-nav {
                background: rgba(15, 23, 42, 0.8);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid rgba(212, 175, 55, 0.1);
            }
            .hero-gradient {
                background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.1), transparent),
                            radial-gradient(circle at bottom left, rgba(59, 130, 246, 0.05), transparent);
            }
        </style>
    </head>
    <body class="antialiased bg-[#0F172A] text-slate-200 selection:bg-amber-500/30">
        
        <!-- Navigation -->
        <nav class="fixed w-full z-50 glass-nav">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center shadow-lg shadow-amber-500/20">
                            <svg class="w-6 h-6 text-[#0F172A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tighter gold-gradient-text uppercase">Judiciary e-Portal</span>
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-amber-500 text-[#0F172A] font-bold rounded-full hover:bg-amber-400 transition transform hover:scale-105">Command Center</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-amber-500 transition">Portal Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-2 border-2 border-amber-500/50 text-amber-500 font-bold rounded-full hover:bg-amber-500/10 transition">Officer Enrollment</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative pt-32 pb-20 hero-gradient min-h-screen flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="inline-block px-4 py-1.5 mb-6 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 text-xs font-bold tracking-widest uppercase">
                            Next-Gen Case Management
                        </div>
                        <h1 class="text-6xl md:text-7xl font-black text-white mb-8 leading-[1.1] font-['Playfair_Display']">
                            Advancing <span class="gold-gradient-text">Justice</span> through Innovation.
                        </h1>
                        <p class="text-xl text-slate-400 mb-10 leading-relaxed max-w-xl">
                            The unified platform for Pre-Trial Conferences, automated scheduling, and secure judicial communication. Precision engineered for efficiency.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-amber-500 text-[#0F172A] font-black rounded-xl hover:bg-amber-400 transition-all shadow-xl shadow-amber-500/20 flex items-center gap-2 group">
                                Access Portal 
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                            <a href="#" class="px-8 py-4 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-700 transition flex items-center gap-2 border border-slate-700">
                                Public Case Search
                            </a>
                        </div>
                    </div>
                    
                    <!-- Decorative Visual -->
                    <div class="relative hidden lg:block">
                        <div class="absolute -inset-4 bg-amber-500/10 blur-3xl rounded-full"></div>
                        <div class="premium-card relative border-amber-500/30 p-8">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            </div>
                            <div class="space-y-6">
                                <div class="h-4 bg-slate-800 rounded w-3/4"></div>
                                <div class="h-4 bg-slate-800 rounded w-1/2"></div>
                                <div class="pt-4 border-t border-slate-800">
                                    <div class="flex justify-between items-center">
                                        <div class="space-y-2">
                                            <div class="h-3 bg-amber-500/20 rounded w-24"></div>
                                            <div class="h-2 bg-slate-800 rounded w-16"></div>
                                        </div>
                                        <div class="w-12 h-12 rounded-full bg-amber-500/10 border border-amber-500/30"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </body>
</html>
