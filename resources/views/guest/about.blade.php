<x-guest-layout>
    {{-- resources/views/about.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About - {{ config('app.name', 'Spicey.co') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#1b1b18] bg-[#fffdf5]">

    {{-- Header --}}

    {{-- Page Content --}}
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        
        {{-- Hero Section --}}
        <section class="text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-4">About</h1>
            <p class="text-[#6f6655] max-w-2xl mx-auto">
            </p>
        </section>

<section class="relative w-full bg-cover bg-center bg-no-repeat">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-32 flex flex-col lg:flex-row items-center gap-12">
        {{-- Left: Text --}}
        <div class="flex-1 text-left text-[#1b1b18]">
            <h2 class="text-5xl sm:text-5xl leading-tight mb-6">
                Hi, my name is <br>
                <span class="text-[#000] font-extrabold">Althea Candido</span>
            </h2>
            <p class="text-lg leading-relaxed">
                I’m an IT student who created <span class="font-bold">spicey.co</span> out of love for creativity 
                and making connections through my sculpted pieces. What began as a small idea has grown into a 
                passion project where I can blend art and storytelling.
            </p>
        </div>

        {{-- Right: Image --}}
        <div class="flex-1 flex justify-center">
            <img src="{{ asset('img/mee.png') }}" 
                 alt="sculpted piece"
                 class="w-full max-w-xl h-auto object-contain transform transition duration-300 hover:scale-110">
        </div>
    </div>
</section>



{{-- Story section with background image, text left, no right image --}}
<!-- <section class="relative overflow-hidden">
    
    <div class="absolute inset-0 bg-cover bg-center"
         style="background-image:url('{{ asset('img/ab.png') }}')"></div>
   

    <div class="relative max-w-7xl mx-auto px-6 lg:px-12 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-8">

         
            <div class="space-y-4">
                <h2 class="text-2xl md:text-3xl font-bold text-[#1b1b18]">My Story</h2>
                <p class="text-[#1b1b18]/90 leading-relaxed">
                    Hello! I’m [Your Name], and this is where you can share your personal background.
                    Talk about your inspiration, challenges you’ve overcome, or the goals that push you forward.
                    For example: <em>“I started Spicey.co out of a love for creativity, technology, and
                    making meaningful connections. What began as a small idea has grown into a passion
                    project where I can blend design, storytelling, and innovation.”</em>
                </p>
                <p class="text-[#1b1b18]/90 leading-relaxed">
                    Add another paragraph with a more personal touch—your hobbies, values, or vision for the future.
                </p>
            </div>

          
            <div class="hidden md:block"></div>

        </div>
    </div>
</section> -->


        {{-- Values / Highlights --}}
        <section>
            <h2 class="text-2xl font-bold mb-6 text-center">What I Believe In</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-white border border-[#eadfc9] rounded-xl p-6 text-center">
                    <h3 class="font-semibold text-lg mb-2">✨ Creativity</h3>
                    <p class="text-sm text-[#6f6655]">Always exploring fresh ideas and unique approaches.</p>
                </div>
                <div class="bg-white border border-[#eadfc9] rounded-xl p-6 text-center">
                    <h3 class="font-semibold text-lg mb-2">🤝 Community</h3>
                    <p class="text-sm text-[#6f6655]">Building connections and fostering collaboration.</p>
                </div>
                <div class="bg-white border border-[#eadfc9] rounded-xl p-6 text-center">
                    <h3 class="font-semibold text-lg mb-2">🌱 Growth</h3>
                    <p class="text-sm text-[#6f6655]">Continuously learning, improving, and evolving.</p>
                </div>
            </div>
        </section>

        {{-- Call to Action --}}
        <section class="text-center">
            <h2 class="text-2xl font-bold mb-4">Let’s Connect!</h2>
            <p class="text-[#6f6655] mb-6">If you’d like to work together, share ideas, or just say hello, feel free to reach out!</p>
            <a href="{{ route('contact') }}" 
               class="inline-block px-6 py-3 text-sm font-semibold border border-[#d7d0bc] rounded-lg bg-[#fffdf5] hover:bg-[#f7f3e6]">
               Contact Me
            </a>
        </section>
    </main>

</body>
</html>

</x-guest-layout>
