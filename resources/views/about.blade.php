@extends('layouts.main')
@section('title', 'About - GP Consulting & Transport GmbH')
@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-accent text-white py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-light opacity-20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-accent opacity-20 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fadeInUp">
                <div class="inline-block mb-4 px-4 py-2 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                    <span class="text-light font-semibold">Our Story</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6">About Us</h1>
                <p class="text-xl md:text-2xl text-amber-100 max-w-3xl mx-auto">Learn about our founder, mission, and the values that drive our <span class="md:text-light">success</span></p>
            </div>
        </div>
        
        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- Founder Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Profile Image -->
                <div class="animate-slideInLeft">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-accent to-primary opacity-20 blur-2xl rounded-full"></div>
                        <div class="relative w-full max-w-md mx-auto aspect-square rounded-2xl overflow-hidden shadow-2xl border-4 border-white group">
                            <img 
                                src="images/Profile.jpg" 
                                alt="Georgios Paranomos - Founder & CEO" 
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                loading="lazy"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-transparent opacity-0 group-hover:opacity-80 transition-opacity duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                                <p class="text-white font-semibold text-2xl">Georgios Paranomos</p>
                                <p class="text-white font-bold text-lg">Founder & CEO</p>
                            </div>
                        </div>
                        <!-- Decorative Elements -->
                        <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-accent opacity-10 rounded-full blur-2xl"></div>
                        <div class="absolute -top-6 -left-6 w-24 h-24 bg-primary opacity-10 rounded-full blur-2xl"></div>
                    </div>
                </div>
                
                <!-- Text Content -->
                <div class="animate-slideInRight">
                    <div class="inline-block mb-4 px-4 py-2 bg-gradient-to-r from-amber-100 to-orange-100 rounded-full">
                        <span class="text-accent font-semibold text-lg">Leadership</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-primary mb-3">Georgios Paranomos</h2>
                    <h3 class="text-xl text-accent font-semibold mb-8">Founder & CEO</h3>
                    <div class="space-y-6 text-gray-700 text-lg leading-relaxed">
                        <p class="relative pl-6 border-l-4 border-accent">
                            <span class="font-semibold text-primary">My name is Georgios Paranomos</span>, founder and CEO of GP Consulting & Transport GmbH.
                        </p>
                        <p>
                            With years of experience in finance, fiduciary services, and international trade, I have built a strong network that I leverage for the benefit of my clients.
                        </p>
                        <p>
                            My philosophy is based on <span class="font-semibold text-primary">professionalism, discretion, and efficiency</span>.
                        </p>
                        <p>
                            I believe in personal attention, long-term relationships, and solutions tailored precisely to the needs of each client.
                        </p>
                    </div>
                    
                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mt-8 pt-8 border-t border-gray-200">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-accent mb-1">15+</div>
                            <div class="text-sm text-gray-600">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-accent mb-1">58+</div>
                            <div class="text-sm text-gray-600">Projects</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-accent mb-1">25+</div>
                            <div class="text-sm text-gray-600">Countries</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="py-20 bg-gradient-to-br from-amber-50 to-orange-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Our Company</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-accent to-primary mx-auto mb-6"></div>
                <p class="text-xl text-gray-700 max-w-4xl mx-auto leading-relaxed">
                    GP Consulting & Transport GmbH was founded with the vision of providing comprehensive, reliable, and personalized services to clients looking to establish or expand their business in Switzerland. Our deep understanding of both local and international business landscapes allows us to offer solutions that are both practical and innovative.
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Mission Card -->
                <div class="mission-card bg-white rounded-2xl shadow-xl overflow-hidden animate-fadeInUp stagger-1">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800'); background-size: cover;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-4">Our Mission</h3>
                        <p class="text-gray-600 leading-relaxed">To provide exceptional consulting services that empower businesses to thrive in the Swiss market through strategic guidance and local expertise.</p>
                    </div>
                </div>
                
                <!-- Global Network Card -->
                <div class="mission-card bg-white rounded-2xl shadow-xl overflow-hidden animate-fadeInUp stagger-2">
                    <div class="h-48 bg-gradient-to-br from-yellow-500 to-amber-600 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800'); background-size: cover;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-4">Global Network</h3>
                        <p class="text-gray-600 leading-relaxed">Leveraging a vast network of professionals and partners worldwide to deliver comprehensive solutions for our clients' international needs.</p>
                    </div>
                </div>
                
                <!-- Promise Card -->
                <div class="mission-card bg-white rounded-2xl shadow-2xl overflow-hidden animate-fadeInUp stagger-3">
                    <div class="h-48 bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?w=800'); background-size: cover;"></div>
                        <svg class="w-20 h-20 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-4">Our Promise</h3>
                        <p class="text-gray-600 leading-relaxed">Uncompromising integrity, personalized service, and results that exceed expectations, every time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Values Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fadeInUp">
                <h2 class="text-4xl md:text-5xl font-bold text-primary mb-4">Our Core Values</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-accent to-primary mx-auto mb-6"></div>
                <p class="text-xl text-secondary max-w-2xl mx-auto">The principles that guide our work and define our company culture</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Value 1 -->
                <div class="value-card bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8 shadow-lg border-l-4 border-accent animate-fadeInUp stagger-1">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-6">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-accent to-primary text-white flex items-center justify-center shadow-lg">
                                <span class="font-bold text-2xl">01</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary mb-3">Integrity</h3>
                            <p class="text-gray-700 leading-relaxed">We conduct our business with the highest ethical standards, ensuring transparency and trust in all our relationships.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Value 2 -->
                <div class="value-card bg-gradient-to-br from-yellow-50 to-amber-50 rounded-2xl p-8 shadow-lg border-l-4 border-primary animate-fadeInUp stagger-2">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-6">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center shadow-lg">
                                <span class="font-bold text-2xl">02</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary mb-3">Excellence</h3>
                            <p class="text-gray-700 leading-relaxed">We are committed to delivering exceptional service and achieving outstanding results for our clients.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Value 3 -->
                <div class="value-card bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-8 shadow-lg border-l-4 border-secondary animate-fadeInUp stagger-3">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-6">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-secondary to-accent text-white flex items-center justify-center shadow-lg">
                                <span class="font-bold text-2xl">03</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary mb-3">Innovation</h3>
                            <p class="text-gray-700 leading-relaxed">We embrace new ideas and technologies to provide cutting-edge solutions to our clients' challenges.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Value 4 -->
                <div class="value-card bg-gradient-to-br from-amber-50 to-yellow-50 rounded-2xl p-8 shadow-lg border-l-4 border-accent animate-fadeInUp stagger-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-6">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-accent to-primary text-white flex items-center justify-center shadow-lg">
                                <span class="font-bold text-2xl">04</span>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary mb-3">Commitment</h3>
                            <p class="text-gray-700 leading-relaxed">We are dedicated to our clients' success and go the extra mile to ensure their satisfaction.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
            <p class="text-xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="services.html" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
                <a href="contact.html" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105 shadow-xl border-2 border-white border-opacity-30">Contact Us</a>
            </div>
        </div>
        <script src="{{asset('script.js')}}"></script>

    </section>
    
@endsection