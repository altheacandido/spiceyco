<x-guest-layout>
    {{-- resources/views/contact.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - {{ config('app.name', 'Spicey.co') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#1b1b18] bg-[#fffdf5]">

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left: Contact Info / Card --}}
            <aside class="lg:col-span-1">
                <div class="bg-white border border-[#eadfc9] rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('img/spiceylogo.png') }}" class="w-10 h-10" alt="Logo">
                        <h2 class="text-xl font-bold">Get in touch</h2>
                    </div>

                    <p class="text-[#6f6655] text-sm leading-relaxed">
                        Questions about an order, shipping, or our plushies? We’re happy to help!
                    </p>

                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">📧</span>
                            <div>
                                <dt class="font-semibold">Email</dt>
                                <dd class="text-[#6f6655]">hello@spicey.co</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">📞</span>
                            <div>
                                <dt class="font-semibold">Phone</dt>
                                <dd class="text-[#6f6655]">(+63) 900-000-0000</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">📍</span>
                            <div>
                                <dt class="font-semibold">Address</dt>
                                <dd class="text-[#6f6655]">
                                    123 Spicey Lane, Quezon City, PH
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5">⏰</span>
                            <div>
                                <dt class="font-semibold">Hours</dt>
                                <dd class="text-[#6f6655]">Mon–Fri, 9:00–17:00 PHT</dd>
                            </div>
                        </div>
                    </dl>

                    {{-- Socials (placeholders) --}}
                    <div class="mt-6 flex items-center gap-3">
                        <a href="#" class="px-3 py-1.5 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">Instagram</a>
                        <a href="#" class="px-3 py-1.5 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">Facebook</a>
                        <a href="#" class="px-3 py-1.5 text-sm rounded border border-[#d7d0bc] hover:bg-[#f7f3e6]">TikTok</a>
                    </div>
                </div>

                {{-- Mini FAQ (UI only) --}}
                <div class="mt-8 bg-white border border-[#eadfc9] rounded-2xl divide-y divide-[#f1e9d6]">
                    <button class="w-full text-left p-4 hover:bg-[#fffdf5]">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">Where is my order?</span>
                            <span>▾</span>
                        </div>
                        <p class="mt-2 text-sm text-[#6f6655]">Preorders may take 2–3 weeks before dispatch. You’ll receive a tracking email once shipped.</p>
                    </button>
                    <button class="w-full text-left p-4 hover:bg-[#fffdf5]">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">Do you ship internationally?</span>
                            <span>▾</span>
                        </div>
                        <p class="mt-2 text-sm text-[#6f6655]">Yes! Duties/taxes may apply depending on your country.</p>
                    </button>
                    <button class="w-full text-left p-4 hover:bg-[#fffdf5]">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">How do I start a return?</span>
                            <span>▾</span>
                        </div>
                        <p class="mt-2 text-sm text-[#6f6655]">Email us your order # within 7 days of delivery and we’ll assist you.</p>
                    </button>
                </div>
            </aside>

            {{-- Right: Contact Form --}}
            <section class="lg:col-span-2">
                <div class="bg-white border border-[#eadfc9] rounded-2xl p-6">
                    <h1 class="text-2xl font-bold">Contact us</h1>
                    <p class="text-sm text-[#6f6655] mt-1">We usually reply within 1–2 business days.</p>

                    {{-- Success / error placeholders --}}
                    {{-- <div class="mt-4 rounded-md border border-green-200 bg-green-50 text-green-800 px-4 py-2 text-sm">Thanks! Your message has been sent.</div> --}}
                    {{-- <div class="mt-4 rounded-md border border-rose-200 bg-rose-50 text-rose-800 px-4 py-2 text-sm">Something went wrong. Please try again.</div> --}}

                    <form class="mt-6 space-y-5" action="#" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="block">
                                <span class="text-sm font-semibold">First name</span>
                                <input type="text" name="first_name" class="mt-1 block w-full rounded-lg border border-[#d7d0bc] bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]" placeholder="Maxine">
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold">Last name</span>
                                <input type="text" name="last_name" class="mt-1 block w-full rounded-lg border border-[#d7d0bc] bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]" placeholder="Bear">
                            </label>
                        </div>

                        <label class="block">
                            <span class="text-sm font-semibold">Email</span>
                            <input type="email" name="email" class="mt-1 block w-full rounded-lg border border-[#d7d0bc] bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]" placeholder="you@example.com">
                        </label>

                        <label class="block">
                            <span class="text-sm font-semibold">Subject</span>
                            <input type="text" name="subject" class="mt-1 block w-full rounded-lg border border-[#d7d0bc] bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]" placeholder="Question about my order">
                        </label>

                        <label class="block">
                            <span class="text-sm font-semibold">Message</span>
                            <textarea name="message" rows="5" class="mt-1 block w-full rounded-lg border border-[#d7d0bc] bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#eadfc9]" placeholder="Write your message here…"></textarea>
                        </label>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" class="rounded border-[#d7d0bc] text-[#1b1b18] focus:ring-[#eadfc9]">
                                Email me a copy of this message
                            </label>

                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#d7d0bc] bg-[#fffdf5] px-4 py-2 text-sm font-semibold hover:bg-[#f7f3e6]">
                                Send message
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Individual Post View (static example) --}}
                <section class="mt-12 bg-white border border-[#eadfc9] rounded-2xl p-6">
                    <h2 class="text-lg font-bold mb-4">Latest Inquiry (Static Example)</h2>
                    <article class="space-y-2 text-sm">
                        <p><span class="font-semibold">Name:</span> Maxine Bear</p>
                        <p><span class="font-semibold">Email:</span> maxine@example.com</p>
                        <p><span class="font-semibold">Subject:</span> Question about my order</p>
                        <p><span class="font-semibold">Message:</span> Hi, when will my pre-order be shipped?</p>
                        <p class="text-gray-500 text-xs">Submitted on: 2025-09-10 14:30</p>
                    </article>
                </section>

                {{-- Map placeholder --}}
                <div class="mt-8 bg-white border border-[#eadfc9] rounded-2xl overflow-hidden">
                    <div class="h-64 bg-[#f7f3e6] grid place-items-center text-[#6f6655] text-sm">
                        Map placeholder (embed Google Maps later)
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
</x-guest-layout>
