<x-guest-layout>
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
</x-guest-layout>
