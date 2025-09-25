{{-- resources/views/shop.blade.php --}}
<x-guest-layout>
   {{-- resources/views/home.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - {{ config('app.name', 'Spicey.co') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#1b1b18] bg-[#fffdf5]">

    {{-- Header (guest/admin logic lives inside this component) --}}
            <div class="absolute inset-0 -z-10 bg-cover bg-center"
             style="background-image:url('{{ asset('img/display.png') }}')"></div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-9">

        <section class="relative w-full bg-cover bg-center bg-no-repeat my-12">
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
        
                <section class="text-center">
                            <!-- Divider -->
        <hr class="border-t-2 border-[#e3e3e0] my-6">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-4">Art Shop</h1>
            <p class="text-[#1b1b18] max-w-2xl mx-auto">
            </p>
        </section>

        {{-- -------------------- Hero Carousel -------------------- --}}
        <section
            x-data="{
                i: 0,
                slides: [
                    { src: '{{ asset('img/hero3.jpg') }}', alt: 'Banner 1' },
                    { src: '{{ asset('img/hero4.jpg') }}', alt: 'Banner 2' },
                    { src: '{{ asset('img/hero2.jpg') }}', alt: 'Banner 3' },
                      { src: '{{ asset('img/hero1.jpg') }}', alt: 'Banner 4' },
                ],
                next(){ this.i = (this.i + 1) % this.slides.length },
                prev(){ this.i = (this.i - 1 + this.slides.length) % this.slides.length }
            }"
            class="relative rounded-xl overflow-hidden border border-[#eadfc9] bg-white"
        >
            {{-- Slides --}}
            <template x-for="(s, idx) in slides" :key="idx">
                <div x-show="i === idx" class="aspect-[16/9] sm:aspect-[16/7] lg:aspect-[16/6]">
                    <img :src="s.src" :alt="s.alt" class="w-full h-full object-cover">
                </div>
            </template>

            {{-- Controls --}}
            <button @click="prev"
                    class="absolute left-3 top-1/2 -translate-y-1/2 px-3 py-2 rounded-full bg-white/80 hover:bg-white shadow">
                ‹
            </button>
            <button @click="next"
                    class="absolute right-3 top-1/2 -translate-y-1/2 px-3 py-2 rounded-full bg-white/80 hover:bg-white shadow">
                ›
            </button>

            {{-- Dots --}}
            <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-2">
                <template x-for="(s, idx) in slides" :key="'dot-'+idx">
                    <button @click="i = idx"
                            class="h-2.5 w-2.5 rounded-full border border-[#d7d0bc]"
                            :class="i === idx ? 'bg-[#1b1b18]' : 'bg-white/70'"></button>
                </template>
            </div>
        </section>

            
        {{-- --------------- Featured / New Products Grid --------------- --}}
        @php
            $products = [
                ['name'=>'Sleeping Duck Tiny Keychain','price'=>'₱2,000.90','image'=>asset('img/p0.jpg'), 'badge' => 'PREORDER'],
                ['name'=>'Apple Fruit Face Figurine','price'=>'₱2,932.75','image'=>asset('img/p2.jpg'), 'badge' => 'PREORDER'],
                ['name'=>'Strawberry Cake Figurine','price'=>'₱3,051.93','image'=>asset('img/p9.jpg'), 'badge' => 'NEW'],
                ['name'=>'Milk Bear Tiny Keychain','price'=>'From ₱570.48','image'=>asset('img/p3.png'), 'badge' => 'ADD-ON'],
                ['name'=>'Mocha Bear Tiny Keychain','price'=>'₱499.00','image'=>asset('img/p8.png'), 'badge' => 'HOT'],
                ['name'=>'Strawberry Head Cat Figurine','price'=>'₱1200.00','image'=>asset('img/p1.jpg'), 'badge' => 'NEW'],
            ];
        @endphp

        <section>
            <div class="flex items-end justify-between mb-6">
                <h2 class="text-2xl font-bold">Featured Products</h2>
                <a href="{{ route('shop') }}"
                   class="text-sm font-semibold px-3 py-2 border border-[#d7d0bc] rounded hover:bg-[#f7f3e6]">
                   View all
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($products as $p)
                    <a href="#"
                       class="group bg-[#fffdf5] border border-[#eadfc9] rounded-xl overflow-hidden hover:shadow-md transition">
                        <div class="aspect-[4/3] bg-[#f7f3e6] relative">
                            <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}"
                                 class="w-full h-full object-cover group-hover:scale-[1.03] transition">
                            @if (!empty($p['badge']))
                                <span class="absolute left-3 top-3 text-[11px] font-bold px-2 py-1 rounded bg-white/90 border border-[#eadfc9]">
                                    {{ $p['badge'] }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-base font-semibold text-[#1b1b18] line-clamp-2">{{ $p['name'] }}</h3>
                            <div class="mt-2 font-bold text-[#1b1b18]">
                                {{ $p['price'] }} <span class="text-xs font-normal text-[#8a7f6a]">PHP</span>
                            </div>
                            <div class="mt-3">
                                <button class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                                    Add to cart
                                </button>
                            </div>
                        </div>
                    </a>
                @endforeach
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

