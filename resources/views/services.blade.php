@extends('layouts.main')
@section('title', "sevices - GP Consulting & Transport GmbH")
@section('content')
    <!-- Page Header with Background Image -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-accent text-white py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-li ght opacity-20 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fadeInUp">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Our Services</h1>
                <p class="text-xl md:text-2xl text-amber-100 max-w-3xl mx-auto">Comprehensive professional solutions for your business success in Switzerland</p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#FEF7E5"/>
            </svg>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="py-16 bg-gradient-to-br from-amber-50 via-white to-orange-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto animate-fadeInUp">
                <p class="text-xl text-gray-700 leading-relaxed">We provide a comprehensive range of professional services designed to support your business operations in Switzerland. Our experienced team ensures compliance, efficiency, and growth for your organization.</p>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service Card 1 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-1">
                    <div class="h-48 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Company Formation & Registration</h3>
                        <p class="text-gray-600 leading-relaxed">Fast, compliant setup of Swiss entities with full regulatory compliance and comprehensive documentation support.</p>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-2">
                    <div class="h-48 bg-gradient-to-br from-secondary to-accent flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Bookkeeping & Trust Services</h3>
                        <p class="text-gray-600 leading-relaxed">Accurate financial records and fiduciary solutions tailored to meet your specific business needs and requirements.</p>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-3">
                    <div class="h-48 bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Corporate Management & Asset Allocation</h3>
                        <p class="text-gray-600 leading-relaxed">Effective administration and strategic safeguarding of assets with professional oversight and guidance.</p>
                    </div>
                </div>

                <!-- Service Card 4 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-4">
                    <div class="h-48 bg-gradient-to-br from-accent to-primary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Escrow Services</h3>
                        <p class="text-gray-600 leading-relaxed">Secure and reliable settlement of financial transactions with complete transparency and peace of mind.</p>
                    </div>
                </div>

                <!-- Service Card 5 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-5">
                    <div class="h-48 bg-gradient-to-br from-secondary to-primary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Financing & Banking Relations</h3>
                        <p class="text-gray-600 leading-relaxed">Expert support in obtaining funding and building strong, lasting banking connections for your business.</p>
                    </div>
                </div>

                <!-- Service Card 6 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-6">
                    <div class="h-48 bg-gradient-to-br from-accent to-secondary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Controlling & Reporting</h3>
                        <p class="text-gray-600 leading-relaxed">Transparent oversight and comprehensive financial reporting to keep all stakeholders informed.</p>
                    </div>
                </div>

                <!-- Service Card 7 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-7 md:col-span-2 lg:col-span-1">
                    <div class="h-48 bg-gradient-to-br from-primary via-accent to-secondary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Directorships & Board Mandates</h3>
                        <p class="text-gray-600 leading-relaxed">Experienced leadership for governance and full compliance with Swiss regulations and best practices.</p>
                    </div>
                </div>

                <!-- Service Card 8 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-8">
                    <div class="h-48 bg-gradient-to-br from-accent to-secondary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3"> Real estate solutions</h3>
                        <p class="text-gray-600 leading-relaxed">Discreet access to off-market properties and tailored investment advisory.</p>
                    </div>
                </div>

                <!-- Service Card 9 -->
                <div class="service-card bg-white rounded-2xl shadow-lg overflow-hidden border border-amber-100 animate-fadeInUp stagger-">
                    <div class="h-48 bg-gradient-to-br from-accent to-secondary flex items-center justify-center">
                        <svg class="w-20 h-20 text-white animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 10.189V14"/><path d="M12 2v3"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                            <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-8.188-3.639a2 2 0 0 0-1.624 0L3 14a11.6 11.6 0 0 0 2.81 7.76"/>
                            <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1s1.2 1 2.5 1c2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-primary mb-3">Shipping solutions</h3>
                        <p class="text-gray-600 leading-relaxed">Bespoke consulting, financing, and management for global vessel acquisitions and maritime projects.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-gradient-to-br from-amber-50 to-orange-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Why Choose GPCT?</h2>
                <p class="text-xl text-secondary max-w-2xl mx-auto">Your trusted partner for excellence in Swiss business services</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Benefit 1 -->
                <div class="benefit-item bg-white rounded-xl shadow-lg p-8 text-center animate-fadeInUp stagger-1">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-primary mb-3">SRO Licensed</h4>
                    <p class="text-gray-600">Fully regulated by <a href="https://www.finma.ch/en">FINMA</a></p>
                </div>

                <!-- Benefit 2 -->
                <div class="benefit-item bg-white rounded-xl shadow-lg p-8 text-center animate-fadeInUp stagger-2">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-primary mb-3">International Network</h4>
                    <p class="text-gray-600">Access to trusted partners across Europe and beyond</p>
                </div>

                <!-- Benefit 3 -->
                <div class="benefit-item bg-white rounded-xl shadow-lg p-8 text-center animate-fadeInUp stagger-3">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-primary mb-3">Local Expertise</h4>
                    <p class="text-gray-600">Deep knowledge of Swiss regulations and business environment</p>
                </div>

                <!-- Benefit 4 -->
                <div class="benefit-item bg-white rounded-xl shadow-lg p-8 text-center animate-fadeInUp stagger-4">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-primary mb-3">Personalized Service</h4>
                    <p class="text-gray-600">Tailored solutions for each client's unique needs</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-primary via-accent to-secondary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('/assets/team.png'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-10 right-10 w-72 h-72 bg-light opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-accent opacity-10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 animate-fadeInUp">Ready to Get Started?</h2>
            <p class="text-xl md:text-2xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="{{route('contact')}}" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Contact Us</a>
            </div>
        </div>
        <script src="{{asset('script.js')}}"></script>
    </section>
    
@endsection