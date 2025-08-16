@extends('layouts.app')

@section('title', 'SerendibMade - Contact Us')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&family=Raleway:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-500 { animation-delay: 0.5s; }
    </style>

    <!-- 🌿 Contact Section -->
    <section 
        class="w-full min-h-[500px] md:min-h-[650px] bg-cover bg-center flex items-center justify-center px-6"
        style="background-image: url('{{ asset('Images_used/Contactus_images/img1.png') }}');">

        <div class="backdrop-blur-md bg-white/70 rounded-3xl p-10 w-full max-w-6xl shadow-xl animate-fadeInUp delay-100">

            <!-- Title + Intro -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-green-800 mb-4 animate-fadeInUp delay-100">Contact Us</h1>
                <p class="text-lg md:text-xl text-gray-700 max-w-3xl mx-auto animate-fadeInUp delay-300">
                    We'd love to hear from you! Whether you have a question, feedback, or just want to say hello — 
                    reach out to us through any of the channels below.
                </p>
            </div>

            <!-- Contact Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Location -->
                <div class="bg-white p-8 rounded-2xl shadow-md text-center hover:shadow-lg transition duration-300 hover:scale-105 animate-fadeInUp delay-100">
                    <i class="bx bx-location-plus text-green-700 text-5xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Our Head Office</h3>
                    <p class="text-gray-600">Colombo 07, Sri Lanka</p>
                </div>

                <!-- Email -->
                <div class="bg-white p-8 rounded-2xl shadow-md text-center hover:shadow-lg transition duration-300 hover:scale-105 animate-fadeInUp delay-300">
                    <i class="bx bx-envelope text-green-700 text-5xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Email Us</h3>
                    <p class="text-gray-600">serendibmade@gmail.com</p>
                </div>

                <!-- Phone -->
                <div class="bg-white p-8 rounded-2xl shadow-md text-center hover:shadow-lg transition duration-300 hover:scale-105 animate-fadeInUp delay-500">
                    <i class="bx bx-phone text-green-700 text-5xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Call Us</h3>
                    <p class="text-gray-600">+94 075 034 4245</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 🗺 Map & Hours -->
    <div class="w-full bg-green-50 py-16 px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- 🕒 Opening Times -->
            <div class="bg-white shadow-lg rounded-2xl p-10 text-center transition hover:shadow-2xl duration-300 hover:scale-105 animate-fadeInUp delay-100">
                <h2 class="text-4xl font-bold text-green-800 mb-6">Opening Hours</h2>
                <div class="text-lg text-gray-700 space-y-6">
                    <div>
                        <p class="font-semibold text-gray-800">Monday – Friday</p>
                        <p>9:00 AM – 7:00 PM</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Saturday & Sunday</p>
                        <p>8:00 AM – 8:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- 🗺 Map -->
            <div class="overflow-hidden rounded-2xl shadow-xl min-h-[400px] transition-transform duration-500 hover:scale-105 animate-fadeInUp delay-300">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2986.237217866108!2d79.86485650216356!3d6.902399153328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2597c71921dab%3A0x8fe1cd648229bc6e!2sArcade%20Independence%20Square!5e0!3m2!1sen!2slk!4v1753533640214!5m2!1sen!2slk" 
                    width="100%" 
                    height="100%" 
                    class="w-full h-[400px]" 
                    style="border:0;" 
                    allowfullscreen 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    @include('partials.footer')
@endsection
