@extends('layouts.main')

@section('title', 'Privacy Policy - GP Consulting & Transport GmbH')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-accent text-white py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1600'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-light opacity-20 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fadeInUp">
                <div class="inline-block mb-4 px-4 py-2 bg-white bg-opacity-20 rounded-full backdrop-blur-sm">
                    <span class="text-light font-semibold">Legal Documentation</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-4">Privacy Policy</h1>
                <p class="text-xl text-amber-100">Your data protection and privacy rights</p>
            </div>
        </div>
    </section>

    <!-- Legal Content -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Introduction -->
            <div class="mb-16 animate-fadeInUp stagger-1">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-accent to-primary rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-4">Introduction</h2>
                        <p class="text-gray-700 leading-relaxed text-lg">GP Consulting & Transport GmbH ("we", "us", "our") is committed to protecting and respecting your privacy. This Privacy Policy explains how we collect, use, disclose, and protect your personal data when you visit our website gpct.ch (the "Website") or when you use our services.</p>
                    </div>
                </div>
            </div>

            <!-- Data Controller -->
            <div class="mb-16 animate-fadeInUp stagger-2">
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8 border-l-4 border-accent">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-12 h-12 bg-white rounded-xl flex items-center justify-center mr-4 shadow-md">
                            <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-primary mb-4">Data Controller</h2>
                            <div class="space-y-2 text-gray-700 text-lg">
                                <p class="font-semibold text-primary">GP Consulting & Transport GmbH</p>
                                <p>Chamerstrasse 176</p>
                                <p>6300 Zug, Switzerland</p>
                            </div>
                            <p class="text-gray-700 leading-relaxed text-lg mt-4">We are the controller responsible for the processing of your personal data in accordance with the Swiss Federal Act on Data Protection (nFADP) and, where applicable, the EU General Data Protection Regulation (GDPR).</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- What Data We Collect -->
            <div class="mb-16 animate-fadeInUp stagger-3">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-4">What Data We Collect</h2>
                        <p class="text-gray-700 text-lg mb-4">We may collect and process the following categories of data:</p>
                    </div>
                </div>
                <div class="space-y-4 ml-16">
                    <div class="bg-white border-l-4 border-accent p-6 rounded-r-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="font-semibold text-xl text-primary mb-2">Personal Identification Information</h3>
                        <p class="text-gray-600">Name, email address, phone number, postal address</p>
                    </div>
                    <div class="bg-white border-l-4 border-primary p-6 rounded-r-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="font-semibold text-xl text-primary mb-2">Financial Information</h3>
                        <p class="text-gray-600">Bank account details, payment/transaction history (only if required for services such as escrow, fiduciary, or consulting)</p>
                    </div>
                    <div class="bg-white border-l-4 border-secondary p-6 rounded-r-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="font-semibold text-xl text-primary mb-2">Technical Data</h3>
                        <p class="text-gray-600">IP address, browser type, operating system, device identifiers, time zone, location data</p>
                    </div>
                    <div class="bg-white border-l-4 border-accent p-6 rounded-r-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="font-semibold text-xl text-primary mb-2">Usage Data</h3>
                        <p class="text-gray-600">Information about how you use our website and services (pages visited, time spent, clicks, etc.)</p>
                    </div>
                    <div class="bg-white border-l-4 border-primary p-6 rounded-r-lg shadow-md hover:shadow-lg transition-shadow">
                        <h3 class="font-semibold text-xl text-primary mb-2">Communication Data</h3>
                        <p class="text-gray-600">Correspondence records when you contact us by email, phone, or via contact forms</p>
                    </div>
                </div>
            </div>

            <!-- How We Use Your Data -->
            <div class="mb-16 animate-fadeInUp stagger-4">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-secondary to-accent rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-4">How We Use Your Data</h2>
                        <p class="text-gray-700 text-lg mb-4">We use your data for the following purposes:</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4 ml-16">
                    <div class="bg-gradient-to-br from-amber-50 to-white p-5 rounded-xl border border-amber-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Service Delivery</h3>
                        <p class="text-gray-600 text-sm">To provide, operate, and maintain our website and services</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white p-5 rounded-xl border border-orange-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Client Relationship Management</h3>
                        <p class="text-gray-600 text-sm">To process requests, transactions, contracts, and escrow arrangements</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white p-5 rounded-xl border border-orange-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Improvement & Personalization</h3>
                        <p class="text-gray-600 text-sm">To enhance your user experience and adapt services to your needs</p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-50 to-white p-5 rounded-xl border border-amber-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Communication</h3>
                        <p class="text-gray-600 text-sm">To respond to inquiries, send service updates, or provide relevant information</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white p-5 rounded-xl border border-orange-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Security & Fraud Prevention</h3>
                        <p class="text-gray-600 text-sm">To protect our services and ensure compliance with AML/SRO requirements</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white p-5 rounded-xl border border-orange-100 shadow-md hover:shadow-xl">
                        <h3 class="font-semibold text-lg text-primary mb-2">Legal Compliance</h3>
                        <p class="text-gray-600 text-sm">To fulfill obligations under Swiss law, tax regulations, and legal duties</p>
                    </div>
                </div>
            </div>

            <!-- Data Sharing -->
            <div class="mb-16 animate-fadeInUp stagger-5">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-accent to-primary rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-4">Data Sharing and Disclosure</h2>
                        <p class="text-gray-700 text-lg mb-4">We only share your data when necessary and lawful:</p>
                        <ul class="space-y-3 text-gray-700 text-lg">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-accent mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>With trusted service providers and professional partners (e.g. legal, tax, and IT experts) who assist us in delivering our services.</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-accent mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>With financial institutions or regulatory bodies where required (e.g. SRO reporting obligations).</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-accent mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>If legally required by courts, regulators, or authorities.</span>
                            </li>
                        </ul>
                        <p class="text-lg font-semibold text-primary mt-6">We do not sell or trade your personal data.</p>
                    </div>
                </div>
            </div>

            <!-- Additional Sections -->
            <div class="space-y-12">
                <!-- International Data Transfers -->
                <div class="animate-fadeInUp stagger-6 bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-primary mb-4">International Data Transfers</h2>
                    <p class="text-gray-700 leading-relaxed text-lg">If your personal data is transferred outside Switzerland or the EEA, we ensure adequate safeguards (such as Standard Contractual Clauses) are in place to protect your data.</p>
                </div>

                <!-- Data Retention -->
                <div class="animate-fadeInUp stagger-7 bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-primary mb-4">Data Retention</h2>
                    <p class="text-gray-700 leading-relaxed text-lg">We retain personal data only as long as necessary for the purposes set out in this Privacy Policy, or as required by Swiss law (e.g. statutory retention periods under AMLA, tax, or commercial law may require us to store records for 10 years).</p>
                </div>

                <!-- Cookies -->
                <div class="animate-fadeInUp stagger-7 bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-primary mb-4">Cookies and Tracking</h2>
                    <p class="text-gray-700 leading-relaxed text-lg">Our website may use cookies and similar technologies to improve user experience and analyze website traffic. You can manage cookie preferences in your browser settings.</p>
                </div>
            </div>

            <!-- Your Rights -->
            <div class="mt-16 mb-16 animate-fadeInUp bg-gradient-to-br from-primary to-accent text-white rounded-2xl p-10 shadow-2xl">
                <h2 class="text-3xl font-bold mb-6">Your Rights</h2>
                <p class="text-amber-100 text-lg mb-6">You have the following rights under Swiss and EU law:</p>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to access and obtain a copy of your personal data</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to rectification of inaccurate or incomplete data</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to erasure ("right to be forgotten") where applicable</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to restrict or object to processing</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to data portability</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-amber-300 mr-3 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Right to withdraw consent at any time</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-primary via-accent to-secondary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/team.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="absolute top-10 right-10 w-72 h-72 bg-light opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-accent opacity-10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-6 animate-fadeInUp">Ready to Get Started?</h2>
            <p class="text-xl mb-10 max-w-2xl mx-auto text-amber-100 animate-fadeInUp">Discover how we can help your business thrive in Switzerland with our proven expertise.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp">
                <a href="{{ url('/services') }}" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-semibold text-lg hover:bg-light transition-all transform hover:scale-105 shadow-xl">Explore Services</a>
                <a href="{{ url('/contact') }}" class="inline-block bg-accent text-white px-10 py-4 rounded-lg font-semibold text-lg hover:bg-opacity-90 transition-all transform hover:scale-105 shadow-xl border-2 border-white border-opacity-30">Contact Us</a>
            </div>
        </div>
        <script src="{{asset('script.js')}}"></script>

    </section>
@endsection