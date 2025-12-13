<x-guest-layout>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - {{ config('app.name', 'Spicey.co') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#1b1b18] bg-[#fffdf5]">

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

            <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-2">
                <template x-for="(s, idx) in slides" :key="'dot-'+idx">
                    <button @click="i = idx"
                            class="h-2.5 w-2.5 rounded-full border border-[#d7d0bc]"
                            :class="i === idx ? 'bg-[#1b1b18]' : 'bg-white/70'"></button>
                </template>
            </div>
        </section>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl font-bold mb-6">Shop</h1>

    {{-- Flash success message --}}
    @if(session('success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 text-green-800 px-4 py-2 text-sm">
            {{ session('success') }}
        </div>
    @endif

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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($products as $p)
            <div class="group bg-white border border-[#eadfc9] rounded-xl overflow-hidden hover:shadow-md transition">
                <div class="aspect-[4/3] bg-[#f7f3e6]">
                    <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <h3 class="text-base font-semibold">{{ $p['name'] }}</h3>
                    <div class="mt-2 font-bold">{{ $p['price'] }}</div>
                    <div class="mt-3">
                        <button type="button" onclick="openOrderModal('{{ $p['name'] }}','{{ $p['price'] }}')" 
                                class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                            Order Now
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

{{-- ===================== Review Section ===================== --}}
<section id="reviews" class="max-w-3xl mx-auto bg-white border border-[#eadfc9] rounded-2xl p-8 my-16 shadow-sm">
    <h2 class="text-2xl font-bold text-center mb-4">Share Your Review</h2>
    <p class="text-center text-[#6f6655] mb-8">
        I’d love to hear your thoughts about my creations! 🌷  
        Please leave a short review below — your feedback means a lot.
    </p>

    {{-- Global Error Summary --}}
    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('review_success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 text-green-800 px-4 py-2 text-sm text-center">
            {{ session('review_success') }}
        </div>
    @endif

    {{-- Review Form --}}
    <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                placeholder="Your full name"
                class="w-full rounded-lg border border-[#d7d0bc] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                placeholder="Your email address"
                class="w-full rounded-lg border border-[#d7d0bc] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Rating --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Rating</label>
            <div class="flex items-center gap-2">
                @for ($i = 1; $i <= 5; $i++)
                    <label class="flex items-center gap-1 cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} class="accent-[#f5c742]">
                        <span class="text-[#f5c742] text-lg">★</span>
                    </label>
                @endfor
            </div>
            @error('rating')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Message --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Your Review</label>
            <textarea name="message" rows="4" required
                placeholder="Write your review here..."
                class="w-full rounded-lg border border-[#d7d0bc] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Image Upload --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Upload an Image (optional)</label>
            <input type="file" name="image" accept="image/*"
                class="w-full rounded-lg border border-[#d7d0bc] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]">
            @error('image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-center">
            <button type="submit"
                class="px-6 py-2 font-semibold text-white rounded-lg bg-[#1b1b18] hover:bg-[#3a3a30] transition">
                Submit Review
            </button>
        </div>
    </form>
</section>


</main>

{{-- Order Modal --}}
<div id="orderModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4">Place Order</h3>
        <form action="{{ route('shop.order') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" id="productNameInput" name="product_name">
            <input type="hidden" id="productPriceInput" name="price">

            <p class="font-semibold">Product: <span id="productNameText"></span></p>
            <p class="text-sm text-gray-600 mb-3">Price: <span id="productPriceText"></span></p>

            <input type="text" name="customer_name" placeholder="Your Name" class="w-full rounded border-gray-300">
            <input type="email" name="customer_email" placeholder="Your Email" class="w-full rounded border-gray-300">
            <input type="number" name="quantity" placeholder="Quantity" class="w-full rounded border-gray-300">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('orderModal').classList.add('hidden')" 
                        class="px-3 py-2 rounded bg-gray-200">Cancel</button>
                <button type="submit" class="px-3 py-2 rounded bg-green-600 text-white">Place Order</button>
            </div>
        </form>
    </div>
</div>

<script>
function openOrderModal(name, price) {
    document.getElementById('productNameInput').value = name;
    document.getElementById('productPriceInput').value = price;
    document.getElementById('productNameText').textContent = name;
    document.getElementById('productPriceText').textContent = price;
    document.getElementById('orderModal').classList.remove('hidden');
}
</script>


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

