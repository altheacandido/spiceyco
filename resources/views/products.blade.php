<x-guest-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-8">
            <div class="bg-white border rounded-xl overflow-hidden">
                <img src="{{ asset('img/demo1.jpg') }}" class="w-full h-auto object-cover" alt="Product">
            </div>

            <div>
                <h1 class="text-2xl font-bold ">Strawberry Maxine Heatable Plush</h1>
                <div class="mt-2 text-2xl font-bold">
                    ₱2,932.75 <span class="text-sm font-normal text-[#8a7f6a]">PHP</span>
                </div>

                <p class="mt-4 text-[#5b564c]">
                    Soft, huggable plush with a removable heatable core. Approx 25cm tall. This is a preorder item.
                </p>

                <div class="mt-6 flex items-center gap-3">
                    <label class="text-sm">Qty</label>
                    <input type="number" min="1" value="1"
                           class="w-20 rounded-md border-gray-300 focus:border-gray-400 focus:ring-0">
                </div>

                <div class="mt-6 flex gap-3">
                    <button class="px-4 py-2 rounded bg-[#1b1b18] hover:opacity-90">Add to cart</button>
                    <button class="px-4 py-2 rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">Wishlist</button>
                </div>

                <dl class="mt-8 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-[#8a7f6a]">SKU</dt>
                        <dd>MX-STRAW-001</dd>
                    </div>
                    <div>
                        <dt class="text-[#8a7f6a]">Status</dt>
                        <dd>Preorder</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-[#8a7f6a]">Shipping</dt>
                        <dd>Ships 2–3 weeks after preorder closes.</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-guest-layout>
