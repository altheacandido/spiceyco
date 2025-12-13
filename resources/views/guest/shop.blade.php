<x-guest-layout>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <h1 class="text-2xl font-bold mb-6">Shop</h1>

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
                      <button type="button"
                              onclick="openOrderModal({{ $p->id }}, '{{ $p->name }}', '{{ $p->current_price }}')"
                              class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                          Order Now
                      </button>
                  </div>
              </div>
          </div>
      @endforeach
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

<script>
function openOrderModal(id, name, price) {
    document.getElementById('productIdInput').value = id;
    document.getElementById('productNameText').textContent = name;
    document.getElementById('productPriceText').textContent = parseFloat(price).toFixed(2);
    document.getElementById('orderModal').classList.remove('hidden');
}
</script>
</x-guest-layout>
