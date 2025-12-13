<x-guest-layout>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Shop</h1>
        <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2 w-full max-w-md">
            <input name="q" value="{{ request('q') }}" placeholder="Search products by name or SKU" class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-300" />
            <button type="submit" class="px-3 py-2 bg-amber-500 text-white rounded">Search</button>
            <a href="{{ route('shop') }}" class="px-3 py-2 border rounded text-gray-600">Clear</a>
        </form>
    </div>

  @if(session('success'))
      <div class="mb-4 rounded-md border border-green-200 bg-green-50 text-green-800 px-4 py-2 text-sm">
          {{ session('success') }}
      </div>
  @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($products as $p)
          <div class="group bg-white border border-[#eadfc9] rounded-xl overflow-hidden hover:shadow-md transition">
              <div class="aspect-[4/3] bg-[#f7f3e6] flex items-center justify-center">
                  <img src="{{ asset('img/p'.$p->id.'.jpg') }}" alt="{{ $p->name }}" class="max-h-full max-w-full object-contain">
              </div>
              <div class="p-4">
                  <h3 class="text-base font-semibold">{{ $p->name }}</h3>
                  <div class="mt-2 font-bold">₱{{ number_format($p->current_price, 2) }}</div>
                  <div class="mt-3">
                      @if(auth()->check())
                        <button type="button"
                                onclick="openOrderModal({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ $p->current_price }}')"
                                class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                            Order Now
                        </button>
                      @else
                        <button type="button"
                                onclick="openGuestAuthModal()"
                                class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                            Order Now
                        </button>
                      @endif
                  </div>
              </div>
          </div>
      @endforeach
    </div>

    <div class="mt-6">
        {{ $products->appends(request()->except('page'))->links('vendor.pagination.tailwind-custom') }}
    </div>
</main>


<div id="orderModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white rounded-xl p-6 w-full max-w-md">
      <h3 class="text-lg font-bold mb-4">Place Order</h3>
        <form action="{{ route('shop.order') }}" method="POST" class="space-y-3">
        @csrf
        <input type="hidden" id="productIdInput" name="product_id">

        <p class="font-semibold">Product: <span id="productNameText"></span></p>
        <p class="text-sm text-gray-600 mb-3">Price: <span id="productPriceText"></span></p>

        <input type="text" name="customer_name" placeholder="Your Name"
            class="w-full rounded border-gray-300" required minlength="2">

        <input type="email" name="customer_email" placeholder="Your Email"
            class="w-full rounded border-gray-300" required>

        <input type="number" name="quantity" placeholder="Quantity"
            class="w-full rounded border-gray-300" required min="1">

        <div class="flex justify-end gap-2">
            <button type="button" onclick="document.getElementById('orderModal').classList.add('hidden')" 
                    class="px-3 py-2 rounded bg-gray-200">Cancel</button>
            <button type="submit" class="px-3 py-2 rounded bg-green-600 text-white">
                Place Order
            </button>
        </div>
    </form>
  </div>
</div>

<!-- Guest auth required modal -->
<div id="guestAuthModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md text-center">
        <h3 class="text-lg font-bold mb-2">Please sign in to order</h3>
        <p class="text-sm text-gray-600 mb-4">You must be logged in to place orders. Please sign in or register to continue.</p>
        <div class="flex justify-center gap-3">
            <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-amber-500 text-white">Sign In</a>
            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="px-4 py-2 rounded border">Register</a>
            @endif
            <button onclick="closeGuestAuthModal()" class="px-4 py-2 rounded border bg-gray-100">Cancel</button>
        </div>
    </div>
</div>

<script>
function openOrderModal(id, name, price) {
    document.getElementById('productIdInput').value = id;
    document.getElementById('productNameText').textContent = name;
    document.getElementById('productPriceText').textContent = parseFloat(price).toFixed(2);
    document.getElementById('orderModal').classList.remove('hidden');
}

function openGuestAuthModal(){
    document.getElementById('guestAuthModal').classList.remove('hidden');
}

function closeGuestAuthModal(){
    document.getElementById('guestAuthModal').classList.add('hidden');
}
</script>
</x-guest-layout>
