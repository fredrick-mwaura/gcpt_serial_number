@extends('layouts.main')
@section('title', 'Contact us - GP Consulting & Transport GmbH')
@section('content')
 <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-accent text-white py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-light opacity-20 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fadeInUp">
                <div class="inline-block mb-4 px-4 py-2 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                    <span class="text-light font-semibold">Get In Touch</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-4">Contact Us</h1>
                <p class="text-xl text-amber-100">Ready to transform your business? Reach out and let's explore how we can help you achieve your goals.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Contact Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl p-8 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:-translate-y-2 lg:sticky lg:top-24">
                        <h2 class="text-3xl font-bold text-primary mb-8">Get in Touch</h2>
                        
                        <div class="space-y-6">
                            <!-- Address -->
                            <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-gradient-to-r hover:from-accent/5 hover:to-primary/5 transition-all duration-300 hover:translate-x-2">
                                <div class="flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-accent to-primary flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-dark mb-1">Address</h4>
                                    <p class="text-secondary text-sm leading-relaxed">Chamerstrasse 176<br>6300 Zug, Switzerland</p>
                                </div>
                            </div>
                            
                            <!-- Business Hours -->
                            <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-gradient-to-r hover:from-accent/5 hover:to-primary/5 transition-all duration-300 hover:translate-x-2">
                                <div class="flex-shrink-0 w-14 h-14 rounded-xl bg-gradient-to-br from-accent to-primary flex items-center justify-center shadow-lg">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-dark mb-1">Business Hours</h4>
                                    <p class="text-secondary text-sm leading-relaxed">Mon - Fri: 9:00 AM - 5:00 PM<br>Sat & Sun: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl p-8 md:p-12 shadow-2xl hover:shadow-3xl transition-shadow duration-300">
                        @if(session('success'))
                            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <form action="{{ route('messages.store') }}" method="POST" class="space-y-6" id="contactForm">
                            @csrf
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Title -->
                                <div>
                                    <label for="title" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">Title <span class="text-red-500">*</span></label>
                                    <select id="title" name="title" required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30">
                                        <option value="">Select title</option>
                                        <option value="mr">Mr.</option>
                                        <option value="mrs">Mrs.</option>
                                        <option value="ms">Ms.</option>
                                        <option value="dr">Dr.</option>
                                        <option value="prof">Prof.</option>
                                    </select>
                                </div>

                                <div></div>

                                <!-- First Name -->
                                <div>
                                    <label for="firstName" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">First Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="firstName" name="firstName" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30"
                                        placeholder="John">
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <label for="lastName" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">Last Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="lastName" name="lastName" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30"
                                        placeholder="Doe">
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">Email <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30"
                                        placeholder="john.doe@example.com">
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">Phone <span class="text-red-500">*</span></label>
                                    <input type="tel" id="phone" name="phone" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30"
                                        placeholder="+41 00 000 00 00">
                                </div>

                                <!-- City -->
                                <div class="md:col-span-2">
                                    <label for="city" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">City <span class="text-red-500">*</span></label>
                                    <input type="text" id="city" name="city" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30"
                                        placeholder="Zurich">
                                </div>

                                <!-- Interest -->
                                <div class="md:col-span-2">
                                    <label for="interest" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">I am interested in <span class="text-red-500">*</span></label>
                                    <select id="interest" name="interest" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30">
                                        <option value="">Select an option</option>
                                        <option value="financial-consulting">Financial Consulting</option>
                                        <option value="company-formation">Company Formation</option>
                                        <option value="fiduciary-services">Fiduciary Services</option>
                                        <option value="international-trade">International Trade</option>
                                        <option value="business-development">Business Development</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <!-- Message -->
                                <div class="md:col-span-2">
                                    <label for="message" class="block text-xs font-bold text-dark mb-2 uppercase tracking-wider">Your Message <span class="text-red-500">*</span></label>
                                    <textarea id="message" name="message" rows="5" required
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-accent focus:ring-4 focus:ring-accent/10 transition-all duration-200 bg-light/30 resize-none"
                                        placeholder="Tell us about your project or inquiry..."></textarea>
                                </div>

                                <!-- Privacy Policy -->
                                <div class="md:col-span-2 flex items-start gap-3">
                                    <input id="gdpr_consent" name="gdpr_consent" type="checkbox" value="1" required
                                        class="mt-1 w-5 h-5 text-accent focus:ring-accent/50 border-gray-300 rounded cursor-pointer">
                                    <label for="gdpr_consent" class="text-lg text-secondary cursor-pointer">
                                        I have read and agree to the <a href="{{ route('privacy') }}" class="text-secondary hover:text-primary font-semibold underline">Privacy Policy</a> <span class="text-red-500">*</span>
                                    </label>
                                </div>

                                <!-- Submit Button -->
                                <div class="md:col-span-2 pt-4">
                                    <button type="submit" 
                                        class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-primary to-accent text-white font-semibold rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 group">
                                        Send Message
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </button>
                                    
                                    @if($errors->any())
                                        <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                                            <ul class="list-disc list-inside">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                        <div id="form-message" class="mt-4 hidden"></div>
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
            <p class="text-xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise and dedicated service.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="services.html" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
            </div>
        </div>
        <script src="{{asset('script.js')}}"></script>

    </section>
@endsection