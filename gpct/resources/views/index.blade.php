@extends('layouts.main')

@section('title', 'GP Consulting & Transport GmbH - Swiss Financial Consulting')

@section('content')
    <!-- Hero Section with Image Slider -->
    <section class="relative hero-slider">
        <!-- Hero Images -->
        <div class="hero-image active" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/ZGYWhxaiMOc.jpg') }}') center/cover;"></div>
        <div class="hero-image" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/switzerland-5107819-min.jpg') }}') center/cover;"></div>
        <div class="hero-image" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/GPCT Ship Croatia.jpg') }}') center/cover;"></div>
        <div class="hero-image" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/matterhorn-4075686-min.jpg') }}') center/cover;"></div>        
        <!-- Hero Content -->
        <div class="absolute inset-0 flex items-center justify-center z-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="text-reveal">
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight drop-shadow-2xl">
                        <span class="block mb-4">With us, the roadways</span>
                        <span class="block mb-4">are short </span>
                        <span class="text-light">and the relationships long.</span>
                    </h1>
                </div>
                
                <div class="text-reveal-delay-2 text-reveal">
                    <a href="{{ url('/contact') }}" class="inline-block bg-gradient-to-r from-accent to-light hover:from-primary hover:to-accent text-white font-semibold py-4 px-10 rounded-full transition-all duration-300 transform hover:scale-110 shadow-2xl">
                        Get in Touch
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-float">
            <svg class="w-8 h-8 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">
                    Welcome to GP Consulting & Transport GmbH
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-accent to-primary mx-auto mb-6"></div>
                <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto leading-relaxed">
                    Your trusted partner for bespoke solutions in financial consulting, fiduciary services, and project financing.
                </p>
            </div>
            
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8 md:p-12 shadow-xl border border-amber-100 animate-fadeInUp">
                <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-6">
                    We combine deep expertise with an international network to provide efficient, secure, and sustainable solutions – always built on <span class="font-semibold text-primary">trust, discretion, and long-term relationships</span>.
                </p>
                <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
                    As an <span class="font-semibold text-accent">SRO-licensed Swiss firm</span>, we support entrepreneurs and investors in establishing and expanding their businesses in Switzerland with customized solutions that ensure compliance with Swiss regulations and international standards.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="py-20 bg-gradient-to-br from-amber-50 via-orange-50 to-amber-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Our Core Values</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-accent to-primary mx-auto mb-6"></div>
                <p class="text-xl text-secondary max-w-2xl mx-auto">The principles that guide every decision we make</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Value Card 1 -->
                <div class="value-card bg-white rounded-2xl p-8 shadow-xl border-t-4 border-accent animate-fadeInUp stagger-1">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3 text-center">Client Focus</h3>
                    <p class="text-gray-600 text-center leading-relaxed">Tailored, professional, and respectful solutions designed around your unique needs</p>
                </div>
                
                <!-- Value Card 2 -->
                <div class="value-card bg-white rounded-2xl p-8 shadow-xl border-t-4 border-primary animate-fadeInUp stagger-2">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3 text-center">Transparency</h3>
                    <p class="text-gray-600 text-center leading-relaxed">Clear and open communication at every step of our partnership</p>
                </div>
                
                <!-- Value Card 3 -->
                <div class="value-card bg-white rounded-2xl p-8 shadow-xl border-t-4 border-secondary animate-fadeInUp stagger-3">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-100 to-amber-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3 text-center">Responsibility</h3>
                    <p class="text-gray-600 text-center leading-relaxed">Delivering on commitments and standing firmly by our work</p>
                </div>
                
                <!-- Value Card 4 -->
                <div class="value-card bg-white rounded-2xl p-8 shadow-xl border-t-4 border-accent animate-fadeInUp stagger-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-100 to-yellow-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3 text-center">Integrity</h3>
                    <p class="text-gray-600 text-center leading-relaxed">Honest, ethical, and trustworthy business practices always</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">What We Offer</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-accent to-primary mx-auto mb-6"></div>
                <p class="text-xl text-secondary max-w-2xl mx-auto">Comprehensive solutions tailored to your business needs</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group bg-gradient-to-br from-yellow-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-amber-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-accent to-primary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Company Formation</h3>
                    <p class="text-gray-600 mb-4">Fast and compliant setup of Swiss entities with comprehensive support</p>
                    <a href="{{ url('/services') }}" class="text-accent font-semibold hover:text-primary transition-colors inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="group bg-gradient-to-br from-yellow-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-orange-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Fiduciary Services</h3>
                    <p class="text-gray-600 mb-4">Professional bookkeeping and trust services tailored to your needs</p>
                    <a href="{{ url('/services') }}" class="text-accent font-semibold hover:text-primary transition-colors inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                <div class="group bg-gradient-to-br from-yellow-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-yellow-100">
                    <div class="w-14 h-14 bg-gradient-to-br from-secondary to-accent rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Project Financing</h3>
                    <p class="text-gray-600 mb-4">Strategic funding solutions and banking relationship management</p>
                    <a href="{{ url('/services') }}" class="text-accent font-semibold hover:text-primary transition-colors inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 flex flex-col items-center  mx-auto px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-white via-light to-white">
        <h1 class="text-3xl font-bold mb-8">Verify Serial Number</h1>
        
        <!-- Response Message Container -->
        <div id="responseMessage" class="mb-6 w-full max-w-md hidden">
            <!-- Messages will be inserted here by JavaScript -->
        </div>

        <form id="serialVerifyForm" class="flex flex-col w-full max-w-md gap-4">
            @csrf
            <input 
                type="text" 
                name="serialNumber" 
                id="serialNumber"
                placeholder="Enter Serial Number" 
                required 
                class="px-4 py-3 border border-accent rounded-lg focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition-all duration-200"
            >
            <button 
                type="submit" 
                id="submitBtn"
                class="px-6 py-3 bg-gradient-to-r from-accent to-primary text-white font-semibold rounded-lg hover:from-primary hover:to-accent transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
            >
                <span id="submitText">Verify Serial Number</span>
                <span id="loadingSpinner" class="hidden">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </span>
            </button>
        </form>
    </section>


    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-primary via-accent to-secondary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1557804506-669a67965ba0?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-10 right-10 w-72 h-72 bg-light opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-accent opacity-10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 animate-fadeInUp">Ready to Get Started?</h2>
            <p class="text-xl md:text-2xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="{{ url('/services') }}" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
                <a href="{{ url('/contact') }}" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105 shadow-xl border-2 border-white border-opacity-30">Contact Us</a>
            </div>
        </div>
        <script src="{{ asset('js/app.js') }}"></script>
    </section>
@endsection