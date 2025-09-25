<x-app-layout>
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Cart</h1>
      <div class="flex gap-2">
        <a href="{{ route('admin.manageproducts') }}"
           class="inline-flex items-center rounded border px-4 py-2 hover:bg-[#f7f3e6]">Manage Products</a>
        <a href="{{ route('shop') }}"
           class="inline-flex items-center rounded border px-4 py-2 hover:bg-[#f7f3e6]">Open Shop</a>
      </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">
        {{ session('success') }}
      </div>
    @endif

    {{-- If you pass $items from a controller, it will render. Otherwise demo rows appear. --}}
    @php
      $demo = [
        [
          'img' => asset('img/p0.jpg'),
          'name'=> 'Sleeping Duck Tiny Keychain',
          'sku' => 'KCH-001',
          'price'=> 2000.90,
          'qty' => 2,
        ],
        [
          'img' => asset('img/p2.jpg'),
          'name'=> 'Apple Fruit Face Figurine',
          'sku' => 'FIG-104',
          'price'=> 2932.75,
          'qty' => 1,
        ],
      ];
      $rows = isset($items) ? $items : $demo; // $items = [['img'=>..., 'name'=>..., 'sku'=>..., 'price'=>..., 'qty'=>...], ...]
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      {{-- Items table --}}
      <section class="lg:col-span-2">
        <div class="overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
          <table class="min-w-full text-sm">
            <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
              <tr>
                <th class="px-4 py-3">
                  <input type="checkbox" class="h-4 w-4">
                </th>
                <th class="px-4 py-3 font-semibold">Item</th>
                <th class="px-4 py-3 font-semibold">Price</th>
                <th class="px-4 py-3 font-semibold">Qty</th>
                <th class="px-4 py-3 font-semibold">Subtotal</th>
                <th class="px-4 py-3 text-right font-semibold">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#f1e9d6]">
              @forelse($rows as $r)
                @php $subtotal = ($r['price'] ?? 0) * ($r['qty'] ?? 1); @endphp
                <tr class="hover:bg-[#fffdf5]">
                  <td class="px-4 py-4">
                    <input type="checkbox" class="h-4 w-4">
                  </td>
                  <td class="px-4 py-4">
                    <div class="flex items-center gap-3">
                      <img src="{{ $r['img'] ?? '' }}" class="h-12 w-12 rounded object-cover" alt="">
                      <div>
                        <div class="font-semibold">{{ $r['name'] ?? 'Item' }}</div>
                        <div class="text-xs text-gray-500">SKU: {{ $r['sku'] ?? '—' }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-4 py-4">₱{{ number_format((float)($r['price'] ?? 0), 2) }}</td>
                  <td class="px-4 py-4">
                    <div class="inline-flex items-center rounded-lg border">
                      <button type="button" class="px-2 py-1 hover:bg-gray-100">−</button>
                      <input type="number" value="{{ $r['qty'] ?? 1 }}" min="1"
                             class="w-14 border-x text-center py-1 outline-none">
                      <button type="button" class="px-2 py-1 hover:bg-gray-100">+</button>
                    </div>
                  </td>
                  <td class="px-4 py-4 font-semibold">₱{{ number_format((float)$subtotal, 2) }}</td>
                  <td class="px-4 py-4 text-right">
                    <button type="button" class="rounded bg-red-600 text-white px-3 py-1.5 hover:bg-red-700">
                      Remove
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-4 py-12 text-center text-gray-500">Cart is empty</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Bulk actions --}}
        <div class="mt-4 flex flex-wrap items-center gap-2">
          <button type="button" class="rounded border px-3 py-1.5 hover:bg-[#f7f3e6]">Remove Selected</button>
          <button type="button" class="rounded border px-3 py-1.5 hover:bg-[#f7f3e6]">Move to Orders</button>
          <div class="ml-auto flex items-center gap-2">
            <label class="text-sm text-gray-600">Notes:</label>
            <input class="rounded border p-2 w-72" placeholder="Any special instructions?">
          </div>
        </div>
      </section>

      {{-- Summary --}}
      @php
        $sum = 0;
        foreach ($rows as $r) { $sum += (float)($r['price'] ?? 0) * (int)($r['qty'] ?? 1); }
        $shipping = 120.00;
        $discount = 0.00;
        $total = $sum + $shipping - $discount;
      @endphp
      <aside class="lg:col-span-1">
        <div class="sticky top-6 space-y-4">
          <div class="rounded-xl border border-[#eadfc9] bg-white p-4">
            <h2 class="text-lg font-semibold mb-3">Order Summary</h2>
            <dl class="text-sm space-y-2">
              <div class="flex justify-between">
                <dt>Subtotal</dt><dd>₱{{ number_format($sum, 2) }}</dd>
              </div>
              <div class="flex justify-between">
                <dt>Shipping</dt><dd>₱{{ number_format($shipping, 2) }}</dd>
              </div>
              <div class="flex justify-between">
                <dt>Discount</dt><dd>− ₱{{ number_format($discount, 2) }}</dd>
              </div>
              <div class="border-t pt-3 mt-3 flex justify-between text-base font-semibold">
                <dt>Total</dt><dd>₱{{ number_format($total, 2) }}</dd>
              </div>
            </dl>

            <div class="mt-4 flex flex-col gap-2">
              <button type="button" class="w-full rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                Checkout
              </button>
              <button type="button" class="w-full rounded bg-gray-200 px-4 py-2 hover:bg-gray-300">
                Clear Cart
              </button>
            </div>
          </div>

          {{-- Promo code (UI only) --}}
          <div class="rounded-xl border border-[#eadfc9] bg-white p-4">
            <label class="block text-sm font-medium mb-1">Promo Code</label>
            <div class="flex gap-2">
              <input class="flex-1 rounded border p-2" placeholder="Enter code">
              <button type="button" class="rounded border px-3 py-2 hover:bg-[#f7f3e6]">Apply</button>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </main>
</x-app-layout>
