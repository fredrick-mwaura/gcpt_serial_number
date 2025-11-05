<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GP Consulting & Transport GmbH - Swiss Financial Consulting')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/input.css') }}">
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
      <!-- ✅ Vite Assets -->
     <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-amber-50 via-white to-orange-50">
    <!-- Navigation -->
    <nav class="bg-white h-auto shadow-lg sticky top-0 z-50 animate-fadeIn border-b-2 border-accent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="relative z-10 pt-4 pb-2">
                    <a href="{{ url('/') }}" class="flex items-center hover:opacity-80 transition-opacity">
                        <div class="relative inline-block">
                        <!-- Logo -->
                        <img 
                            src="{{ asset('images/logo.png') }}" 
                            alt="GP Consulting & Transport GmbH" 
                            class="h-20 w-auto border-2 border-white rounded-lg bg-white transform hover:scale-105 transition-transform duration-300 relative z-10"
                        >

                        <!-- Gradient overlay following logo shape -->
                        <div 
                            class="absolute inset-0 bg-gradient-to-br from-primary/40 to-accent/40 opacity-80 transition-all duration-500"
                            style="
                            -webkit-mask-image: url('{{ asset('images/logo.png') }}');
                            -webkit-mask-size: contain;
                            -webkit-mask-repeat: no-repeat;
                            -webkit-mask-position: center;
                            mask-image: url('{{ asset('images/logo.png') }}');
                            mask-size: contain;
                            mask-repeat: no-repeat;
                            mask-position: center;
                            ">
                        </div>
                        </div>
                    </a>
                </div>
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-secondary hover:text-primary transition-colors font-medium">Home</a>
                    <a href="{{ url('/about') }}" class="text-secondary hover:text-primary transition-colors font-medium">About</a>
                    <a href="{{ url('/services') }}" class="text-secondary hover:text-primary transition-colors font-medium">Services</a>
                    <a href="{{ url('/references') }}" class="text-secondary hover:text-primary transition-colors font-medium">References</a>
                    <a href="{{ url('/contact') }}" class="bg-gradient-to-r from-primary to-accent text-white px-6 py-2 rounded-lg hover:shadow-lg transition-all font-medium">Contact</a>
                </div>
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden p-2 focus:outline-none">
                    <svg id="menu-icon" class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="close-icon" class="w-8 h-8 text-primary hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Mobile menu (Sidebar) -->
        <div id="mobile-menu" class="mobile-menu md:hidden fixed inset-y-0 right-0 w-64 bg-white shadow-xl z-50">
            <div class="h-full flex flex-col">
                <div class="px-4 py-6 border-b border-gray-200 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-lg">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-auto w-20 ">
                    </div>
                </div>
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <a href="{{ url('/') }}" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>Home</span>
                    </a>
                    <a href="{{ url('/about') }}" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>About</span>
                    </a>
                    <a href="{{ url('/services') }}" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>Services</span>
                    </a>
                    <a href="{{ url('/references') }}" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>References</span>
                    </a>
                    <a href="{{ url('/contact') }}" class="flex items-center px-4 py-3 text-base font-medium text-white bg-gradient-to-r from-primary to-accent rounded-lg hover:opacity-90 transition-opacity">
                        <span>Contact Us</span>
                    </a>
                </nav>
            </div>
        </div>
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-dark to-primary text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 rounded-lg flex items-center justify-center mr-4">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-auto w-20 ">
                        </div>
                        <span class="font-bold text-xl text-light">GP Consulting & Transport GmbH</span>
                    </div>
                    <p class="text-amber-100 leading-relaxed mb-6 max-w-md">Your trusted partner for comprehensive consulting, transport, and fiduciary services with Swiss precision and reliability.</p>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg mb-6 text-light">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-amber-100 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ url('/about') }}" class="text-amber-100 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ url('/services') }}" class="text-amber-100 hover:text-white transition-colors">Services</a></li>
                        <li><a href="{{ url('/references') }}" class="text-amber-100 hover:text-white transition-colors">References</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-white font-semibold">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg mb-6 text-light">Legal</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/privacy') }}" class="text-amber-100 hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms') }}" class="text-amber-100 hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-amber-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-amber-200">&copy; {{ date('Y') }} GP Consulting & Transport GmbH. All rights reserved.</p>
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/license.jpg') }}" alt="Business License" class="h-12 w-auto opacity-90 hover:opacity-100 transition-opacity">
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('script.js') }}"></script>
</body>
</html>