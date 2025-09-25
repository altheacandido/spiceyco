{{-- resources/views/shipping.blade.php --}}
<x-guest-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Shipping Policy • {{ config('app.name', 'Spicey.co') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
    {{-- Hero --}}
<body class="font-sans text-[#1b1b18] bg-[#fffdf5]">
    <section class="bg-[url('{{ asset('img/bg4.png') }}')] bg-cover bg-center">
        <div class="bg-white/60">
            <div class="mx-auto max-w-7xl px-4 py-14">
                <h1 class="text-3xl md:text-4xl font-extrabold">Shipping Policy</h1>
                <p class="mt-2 text-[#6b6658] max-w-2xl">
                    Learn about processing times, shipping methods, costs, and tracking your order.
                </p>
            </div>
        </div>
    </section>

    {{-- Quick summary cards --}}
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-[#eadfc9] bg-white p-5">
                <div class="text-sm text-[#8a7f6a]">Processing</div>
                <div class="mt-1 text-xl font-bold">1–3 business days</div>
            </div>
            <div class="rounded-xl border border-[#eadfc9] bg-white p-5">
                <div class="text-sm text-[#8a7f6a]">Domestic</div>
                <div class="mt-1 text-xl font-bold">2–7 business days</div>
            </div>
            <div class="rounded-xl border border-[#eadfc9] bg-white p-5">
                <div class="text-sm text-[#8a7f6a]">International</div>
                <div class="mt-1 text-xl font-bold">7–21 business days</div>
            </div>
            <div class="rounded-xl border border-[#eadfc9] bg-white p-5">
                <div class="text-sm text-[#8a7f6a]">Tracking</div>
                <div class="mt-1 text-xl font-bold">Email/SMS updates</div>
            </div>
        </div>
    </section>

    {{-- Rates table --}}
    <section class="mx-auto max-w-7xl px-4">
        <div class="rounded-xl border border-[#eadfc9] bg-white overflow-hidden">
            <div class="px-5 py-4 border-b border-[#eadfc9] font-semibold">Shipping Rates (Sample)</div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#fff9e1]">
                        <tr class="text-left">
                            <th class="px-5 py-3">Region</th>
                            <th class="px-5 py-3">Method</th>
                            <th class="px-5 py-3">Order Value</th>
                            <th class="px-5 py-3">Rate</th>
                            <th class="px-5 py-3">ETA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f0ead9]">
                        <tr>
                            <td class="px-5 py-3">Philippines</td>
                            <td class="px-5 py-3">Standard</td>
                            <td class="px-5 py-3">₱0–₱1,999</td>
                            <td class="px-5 py-3">₱120</td>
                            <td class="px-5 py-3">2–5 biz days</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3">Philippines</td>
                            <td class="px-5 py-3">Free Shipping</td>
                            <td class="px-5 py-3">₱2,000+</td>
                            <td class="px-5 py-3">₱0</td>
                            <td class="px-5 py-3">2–5 biz days</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3">International</td>
                            <td class="px-5 py-3">Tracked</td>
                            <td class="px-5 py-3">Any</td>
                            <td class="px-5 py-3">Varies</td>
                            <td class="px-5 py-3">7–21 biz days</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Details sections --}}
    <section class="mx-auto max-w-7xl px-4 mt-10 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl border border-[#eadfc9] bg-white p-6">
                <h2 class="text-xl font-bold">Order Processing</h2>
                <p class="mt-2 text-[#6b6658]">
                    Orders are processed within 1–3 business days (excluding weekends & holidays).
                    During high-volume periods (sales, holidays), processing may take longer.
                </p>
            </div>

            <div class="rounded-xl border border-[#eadfc9] bg-white p-6">
                <h2 class="text-xl font-bold">Shipping & Delivery</h2>
                <ul class="mt-2 list-disc pl-5 space-y-1 text-[#6b6658]">
                    <li>Delivery times start after your order has been processed and shipped.</li>
                    <li>Rural or remote areas may take longer.</li>
                    <li>Carriers may experience delays outside our control (weather, customs, peak season).</li>
                </ul>
            </div>

            <div class="rounded-xl border border-[#eadfc9] bg-white p-6">
                <h2 class="text-xl font-bold">Tracking Your Order</h2>
                <p class="mt-2 text-[#6b6658]">
                    You’ll receive a tracking link via email/SMS when your order ships. It may take
                    24–48 hours for tracking to update.
                </p>
            </div>

            <div class="rounded-xl border border-[#eadfc9] bg-white p-6">
                <h2 class="text-xl font-bold">Returns, Missing, or Damaged Items</h2>
                <p class="mt-2 text-[#6b6658]">
                    If your item arrives damaged or doesn’t arrive, contact us within 7 days of the
                    delivery date (or expected date for missing items). Keep all packaging for claims.
                </p>
            </div>
        </div>

        {{-- FAQ --}}
        <aside class="space-y-4">
            <div class="rounded-xl border border-[#eadfc9] bg-white p-6">
                <h3 class="text-lg font-bold">FAQ</h3>
                <div class="mt-3 space-y-2">
                    <details class="group border border-[#f0ead9] rounded-lg p-3">
                        <summary class="cursor-pointer font-semibold">Do you ship internationally?</summary>
                        <p class="mt-2 text-sm text-[#6b6658]">Yes, to most countries. Rates and ETAs vary by destination.</p>
                    </details>
                    <details class="group border border-[#f0ead9] rounded-lg p-3">
                        <summary class="cursor-pointer font-semibold">Can I change my address?</summary>
                        <p class="mt-2 text-sm text-[#6b6658]">Contact us ASAP. If the order hasn’t shipped, we’ll update it.</p>
                    </details>
                    <details class="group border border-[#f0ead9] rounded-lg p-3">
                        <summary class="cursor-pointer font-semibold">What if the package is lost?</summary>
                        <p class="mt-2 text-sm text-[#6b6658]">We’ll open a carrier investigation. Resolution times vary.</p>
                    </details>
                    <details class="group border border-[#f0ead9] rounded-lg p-3">
                        <summary class="cursor-pointer font-semibold">Customs & duties?</summary>
                        <p class="mt-2 text-sm text-[#6b6658]">Recipients are responsible for any customs, duties, or taxes.</p>
                    </details>
                </div>
            </div>

            <div class="rounded-xl border border-[#eadfc9] bg-[#fff9e1] p-6">
                <h3 class="text-lg font-bold">Need help with an order?</h3>
                <p class="mt-2 text-sm text-[#6b6658]">We’re here to help Monday–Friday, 9am–5pm.</p>
                <a href="{{ route('contact') }}"
                   class="mt-4 inline-flex items-center justify-center px-4 py-2 rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">
                    Contact Support
                </a>
            </div>
        </aside>
    </section>

    {{-- Footer-ish spacer --}}
    <div class="h-14"></div>

</body>
</html>
</x-guest-layout>

