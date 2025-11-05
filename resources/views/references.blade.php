@extends('layouts.main')
@section('title', 'References - GP Consulting & Transport GmbH')
@section('content')
    <!-- Page Header with Pattern Background -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-accent text-white py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-accent opacity-20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-primary opacity-20 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fadeInUp">
                <div class="inline-block mb-4 px-4 py-2 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                    <span class="text-light font-semibold">Portfolio & Case Studies</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Our References</h1>
                <p class="text-xl md:text-2xl text-amber-100 max-w-3xl mx-auto">Proven expertise across diverse industries and sectors, delivering <span class="2xl:text-primary">excellence in </span>every project</p>
            </div>
        </div>
        
        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#FFFBEB"/>
            </svg>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gradient-to-r from-amber-50 to-orange-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="stat-card text-center p-6 bg-white rounded-xl shadow-lg animate-fadeInUp stagger-1">
                    <div class="text-4xl font-bold text-primary mb-2">58+</div>
                    <div class="text-secondary font-medium">Projects Completed</div>
                </div>
                <div class="stat-card text-center p-6 bg-white rounded-xl shadow-lg animate-fadeInUp stagger-2">
                    <div class="text-4xl font-bold text-accent mb-2">25+</div>
                    <div class="text-secondary font-medium">Countries Served</div>
                </div>
                <div class="stat-card text-center p-6 bg-white rounded-xl shadow-lg animate-fadeInUp stagger-3">
                    <div class="text-4xl font-bold text-primary mb-2">99%</div>
                    <div class="text-secondary font-medium">Client Satisfaction</div>
                </div>
                <div class="stat-card text-center p-6 bg-white rounded-xl shadow-lg animate-fadeInUp stagger-4">
                    <div class="text-4xl font-bold text-accent mb-2">15+</div>
                    <div class="text-secondary font-medium">Years Experience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center animate-fadeInUp">
                <p class="text-xl text-gray-700 leading-relaxed">Our references reflect the diversity and quality of our work. We collaborate with companies, investors, and private clients in the fields of finance, transport, and international trade, delivering tailored solutions that drive success.</p>
            </div>
        </div>
    </section>

    <!-- References Grid -->
    <section class="py-20 bg-gradient-to-br from-amber-50 via-orange-50 to-amber-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Reference Card 1 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-accent animate-fadeInUp stagger-1">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-amber-100 to-orange-100 text-accent font-semibold text-sm rounded-full mb-4">Finance</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">International Finance Project</h3>
                        <p class="text-gray-600 leading-relaxed">Advised on complex international finance project involving multiple jurisdictions and regulatory frameworks.</p>
                    </div>
                </div>

                <!-- Reference Card 2 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-primary animate-fadeInUp stagger-2">
                    <div class="h-48 bg-gradient-to-br from-yellow-600 to-amber-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-yellow-100 to-amber-100 text-primary font-semibold text-sm rounded-full mb-4">Escrow</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">Institutional Investor Escrow</h3>
                        <p class="text-gray-600 leading-relaxed">Escrow services for institutional investors in high-value transaction settlement and asset protection.</p>
                    </div>
                </div>

                <!-- Reference Card 3 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-secondary animate-fadeInUp stagger-3">
                    <div class="h-48 bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-orange-100 to-red-100 text-secondary font-semibold text-sm rounded-full mb-4">Transport</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">European Trading Coordination</h3>
                        <p class="text-gray-600 leading-relaxed">Transport coordination for European trading firms with complex logistics and compliance requirements.</p>
                    </div>
                </div>

                <!-- Reference Card 4 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-accent animate-fadeInUp stagger-4">
                    <div class="h-48 bg-gradient-to-br from-amber-600 to-yellow-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-amber-100 to-yellow-100 text-accent font-semibold text-sm rounded-full mb-4">Consulting</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">Business Expansion Advisory</h3>
                        <p class="text-gray-600 leading-relaxed">Strategic consulting for companies expanding operations into the Swiss market with regulatory guidance.</p>
                    </div>
                </div>

                <!-- Reference Card 5 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-primary animate-fadeInUp stagger-5">
                    <div class="h-48 bg-gradient-to-br from-yellow-500 to-orange-600 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1559526324-593bc073d938?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-yellow-100 to-orange-100 text-primary font-semibold text-sm rounded-full mb-4">Fiduciary</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">Asset Management Services</h3>
                        <p class="text-gray-600 leading-relaxed">Comprehensive fiduciary and asset management services for high-net-worth individuals and families.</p>
                    </div>
                </div>

                <!-- Reference Card 6 -->
                <div class="reference-card bg-white rounded-2xl shadow-xl overflow-hidden border-t-4 border-secondary animate-fadeInUp stagger-6">
                    <div class="h-48 bg-gradient-to-br from-orange-600 to-amber-700 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800'); background-size: cover; background-position: center;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="p-6">
                        <span class="reference-tag inline-block px-4 py-1 bg-gradient-to-r from-orange-100 to-amber-100 text-secondary font-semibold text-sm rounded-full mb-4">Finance</span>
                        <h3 class="text-2xl font-bold text-primary mb-3">Project Financing</h3>
                        <p class="text-gray-600 leading-relaxed">Project financing solutions for infrastructure and development initiatives across multiple sectors.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">What Our Clients Say</h2>
                <p class="text-xl text-secondary">Trusted by businesses worldwide</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8 shadow-lg animate-fadeInUp stagger-1">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4 italic">"Professional, reliable, and highly knowledgeable. GPCT made our Swiss expansion seamless."</p>
                    <p class="font-semibold text-primary">— CEO, European Tech Firm</p>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-8 shadow-lg animate-fadeInUp stagger-2">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4 italic">"Exceptional service and deep expertise. Their fiduciary services exceeded our expectations."</p>
                    <p class="font-semibold text-primary">— Investment Director</p>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-8 shadow-lg animate-fadeInUp stagger-2">
                    <div class="flex items-center mb-4">
                        <div class="flex text-accent">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                    </div>
                    <p class="text-gray-700 mb-4 italic">"A trusted partner in every sense. Their attention to detail and compliance is outstanding."</p>
                    <p class="font-semibold text-primary">— Managing Partner, Trading Firm</p>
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
            <p class="text-xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise and dedicated service.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="{{route('services')}}" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
                <a href="{{route('contact')}}" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105 shadow-xl border-2 border-white border-opacity-30">Contact Us</a>
            </div>
        </div>
        <script src="{{ asset('script.js') }}"></script>

    </section>
    
@endsection