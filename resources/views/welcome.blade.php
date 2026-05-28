<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RevTrack - Vehicle Maintenance System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,900&display=swap" rel="stylesheet" />
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: #111111; color: #ffffff; font-family: 'Figtree', sans-serif;">

        {{-- Nav --}}
        <nav style="border-bottom: 1px solid #2a2a2a; position: relative; z-index: 10;">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <a href="/" class="text-white font-black text-xl tracking-widest uppercase">
                    <span style="color: #E8500A;">Rev</span>Track
                </a>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           style="background-color: #E8500A; color: white;"
                           class="px-5 py-2 rounded-md text-sm font-semibold hover:opacity-90 transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm text-gray-400 hover:text-white transition font-medium">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               style="background-color: #E8500A; color: white;"
                               class="px-5 py-2 rounded-md text-sm font-semibold hover:opacity-90 transition">
                                Get Started
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        {{-- Hero with car background --}}
        <section style="
            position: relative;
            overflow: hidden;
            min-height: 600px;
            display: flex;
            align-items: center;
        ">
            {{-- Background image --}}
            <div style="
                position: absolute;
                inset: 0;
                background-image: url('https://images.unsplash.com/photo-1625047509168-a7026f36de04?w=1600&q=80');
                background-size: cover;
                background-position: center;
                filter: brightness(0.25) saturate(0.6);
                z-index: 0;
            "></div>

            {{-- Gradient overlay --}}
            <div style="
                position: absolute;
                inset: 0;
                background: linear-gradient(to bottom, rgba(17,17,17,0.3) 0%, rgba(17,17,17,0.85) 100%);
                z-index: 1;
            "></div>

            {{-- Hero content --}}
            <div class="max-w-7xl mx-auto px-6 py-24 flex flex-col items-center text-center" style="position:relative;z-index:2;width:100%;">
                <span class="text-xs font-bold tracking-widest uppercase mb-4 px-3 py-1 rounded-full"
                      style="background-color: #2a1500; color: #E8500A; border: 1px solid #E8500A33;">
                    Vehicle Maintenance System
                </span>
                <h1 class="text-5xl sm:text-7xl font-black tracking-tight mb-6 leading-tight">
                    Keep Your Fleet<br>
                    <span style="color: #E8500A;">Running Strong</span>
                </h1>
                <p class="text-gray-400 text-lg max-w-xl mb-10 leading-relaxed">
                    Track services, get due reminders, and manage your vehicles all in one place. Never miss a maintenance schedule again.
                </p>
                <div class="flex gap-4 flex-wrap justify-center">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           style="background-color: #E8500A; color: white;"
                           class="px-8 py-3 rounded-md font-bold text-sm hover:opacity-90 transition">
                            Go to Dashboard →
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           style="background-color: #E8500A; color: white;"
                           class="px-8 py-3 rounded-md font-bold text-sm hover:opacity-90 transition">
                            Get Started for Free →
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-8 py-3 rounded-md font-bold text-sm transition"
                           style="border: 1px solid #333; color: #aaa;">
                            Log In
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
            <div>
                <p class="text-4xl font-black" style="color: #E8500A;">10+</p>
                <p class="text-gray-400 text-sm mt-1">Service Types</p>
            </div>
            <div>
                <p class="text-4xl font-black" style="color: #E8500A;">100%</p>
                <p class="text-gray-400 text-sm mt-1">Free to Use</p>
            </div>
            <div>
                <p class="text-4xl font-black" style="color: #E8500A;">24/7</p>
                <p class="text-gray-400 text-sm mt-1">Always Available</p>
            </div>
            <div>
                <p class="text-4xl font-black" style="color: #E8500A;">∞</p>
                <p class="text-gray-400 text-sm mt-1">Vehicles Supported</p>
            </div>
        </section>

        {{-- CTA --}}
        <section style="background-color: #E8500A;">
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <h2 class="text-3xl font-black mb-4 text-white">Ready to take control of your maintenance?</h2>
                <p class="text-orange-100 mb-8 text-sm">Join now and never miss a service again.</p>
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="inline-block bg-white text-black font-bold px-8 py-3 rounded-md text-sm hover:opacity-90 transition">
                        Go to Dashboard →
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-block bg-white text-black font-bold px-8 py-3 rounded-md text-sm hover:opacity-90 transition">
                        Create Free Account →
                    </a>
                @endauth
            </div>
        </section>

        {{-- Footer --}}
        <footer style="border-top: 1px solid #1f1f1f;">
            <div class="max-w-7xl mx-auto px-6 py-8 flex items-center justify-between">
                <span class="font-black text-sm tracking-widest uppercase">
                    <span style="color: #E8500A;">Rev</span>Track
                </span>
                <p class="text-gray-600 text-xs">© {{ date('Y') }} RevTrack. All rights reserved.</p>
            </div>
        </footer>

        <script>lucide.createIcons();</script>
    </body>
</html>