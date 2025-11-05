@extends('layouts.main')
@section('title', 'About - GP Consulting & Transport GmbH')
@section('content')
  <!-- Mobile menu (Sidebar) -->
        <div id="mobile-menu" class="mobile-menu md:hidden fixed inset-y-0 right-0 w-64 bg-white shadow-xl z-50">
            <div class="h-full flex flex-col">
                <div class="px-4 py-6 border-b border-gray-200 flex items-center justify-center">
                    <div class="w-20 h-20 rounded-lg">
                        <img src="./images/logo.png" alt="" class="h-auto w-20 ">
                    </div>
                </div>
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <a href="index.html" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>Home</span>
                    </a>
                    <a href="about.html" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>About</span>
                    </a>
                    <a href="services.html" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>Services</span>
                    </a>
                    <a href="references.html" class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        <span>References</span>
                    </a>
                    <a href="contact.html" class="flex items-center px-4 py-3 text-base font-medium text-white bg-gradient-to-r from-primary to-accent rounded-lg hover:opacity-90 transition-opacity">
                        <span>Contact Us</span>
                    </a>
                </nav>
            </div>
        </div>
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
    </nav>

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
                <a href="{{ route('services') }}" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
                <a href="{{ route('contact') }}" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105 shadow-xl border-2 border-white border-opacity-30">Contact Us</a>
            </div>
        </div>
    </section>
    
@endsection