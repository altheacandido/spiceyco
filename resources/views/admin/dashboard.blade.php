{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    {{-- Optional header slot (keeps Jetstream’s page heading area tidy) --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('manageproducts') }}"
                   class="px-3 py-2 text-sm rounded-lg border border-[#e3e3e0] bg-[#fff9e1] hover:bg-[#fff3c9]">
                    Manage Products
                </a>
                <a href="{{ route('orders') }}"
                   class="px-3 py-2 text-sm rounded-lg border border-[#e3e3e0] bg-white hover:bg-[#faf7ef]">
                    View Orders
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- KPIs --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @php
                    // UI placeholders – replace with real data later
                    $stats = [
                        ['label' => 'Today’s Sales', 'value' => '₱12,480', 'delta' => '+8.2%'],
                        ['label' => 'Orders', 'value' => '57', 'delta' => '+3.1%'],
                        ['label' => 'Visitors', 'value' => '1,284', 'delta' => '+11.4%'],
                        ['label' => 'Conversion', 'value' => '2.9%', 'delta' => '+0.3%'],
                    ];
                @endphp

                @foreach ($stats as $s)
                    <div class="rounded-xl border border-[#eadfc9] bg-[#fffdf5] p-5">
                        <div class="text-sm text-[#8a7f6a]">{{ $s['label'] }}</div>
                        <div class="mt-1 text-2xl font-bold text-[#1b1b18]">{{ $s['value'] }}</div>
                        <div class="mt-1 text-xs font-medium text-emerald-700">{{ $s['delta'] }} vs. yesterday</div>
                    </div>
                @endforeach
            </div>

            {{-- Charts / Overview --}}
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 rounded-xl border border-[#eadfc9] bg-white">
                    <div class="p-5 border-b border-[#f0ebdd]">
                        <h3 class="font-semibold text-[#1b1b18]">Sales (last 7 days)</h3>
                        <p class="text-sm text-[#8a7f6a]">UI placeholder — plug your chart here</p>
                    </div>
                    <div class="p-6">
                        {{-- Chart placeholder box --}}
                        <div class="h-60 rounded-lg bg-[#fff9e1] border border-[#eadfc9] grid place-items-center">
                            <span class="text-[#8a7f6a] text-sm">Add your chart library (e.g., Chart.js) later</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-[#eadfc9] bg-white">
                    <div class="p-5 border-b border-[#f0ebdd]">
                        <h3 class="font-semibold text-[#1b1b18]">Top Products</h3>
                    </div>
                    <ul class="divide-y divide-[#f3eee1]">
                        @foreach ([
                            ['name' => 'Strawberry Maxine Plush', 'sold' => 32],
                            ['name' => 'Tangerine Maxine Plush', 'sold' => 25],
                            ['name' => 'Summer Printables Pack', 'sold' => 19],
                            ['name' => 'Route Shipping Protection', 'sold' => 17],
                        ] as $p)
                            <li class="p-4 flex items-center justify-between">
                                <span class="text-sm text-[#1b1b18]">{{ $p['name'] }}</span>
                                <span class="text-sm font-semibold text-[#1b1b18]">{{ $p['sold'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Recent Orders + Quick Actions --}}
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 rounded-xl border border-[#eadfc9] bg-white overflow-hidden">
                    <div class="p-5 border-b border-[#f0ebdd]">
                        <h3 class="font-semibold text-[#1b1b18]">Recent Orders</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-[#fffdf5] text-[#8a7f6a]">
                                <tr>
                                    <th class="text-left px-5 py-3 font-medium">Order #</th>
                                    <th class="text-left px-5 py-3 font-medium">Customer</th>
                                    <th class="text-left px-5 py-3 font-medium">Items</th>
                                    <th class="text-left px-5 py-3 font-medium">Total</th>
                                    <th class="text-left px-5 py-3 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f3eee1]">
                                @foreach ([
                                    ['id'=>'#10045','name'=>'Althea M.','items'=>2,'total'=>'₱1,945.00','status'=>'Paid'],
                                    ['id'=>'#10044','name'=>'Mia K.','items'=>1,'total'=>'₱2,932.75','status'=>'Paid'],
                                    ['id'=>'#10043','name'=>'Ken T.','items'=>3,'total'=>'₱3,284.50','status'=>'Pending'],
                                    ['id'=>'#10042','name'=>'Oli P.','items'=>1,'total'=>'₱351.93','status'=>'Paid'],
                                ] as $o)
                                    <tr class="hover:bg-[#fffdf5]">
                                        <td class="px-5 py-3 font-medium text-[#1b1b18]">{{ $o['id'] }}</td>
                                        <td class="px-5 py-3 text-[#1b1b18]">{{ $o['name'] }}</td>
                                        <td class="px-5 py-3 text-[#1b1b18]">{{ $o['items'] }}</td>
                                        <td class="px-5 py-3 font-semibold text-[#1b1b18]">{{ $o['total'] }}</td>
                                        <td class="px-5 py-3">
                                            @php
                                                $badge = $o['status'] === 'Paid'
                                                    ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                                    : 'bg-amber-100 text-amber-800 border-amber-200';
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs rounded-full border {{ $badge }}">
                                                {{ $o['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-[#f0ebdd] text-right">
                        <a href="{{ route('orders') }}" class="text-sm text-[#6d6351] hover:underline">See all orders →</a>
                    </div>
                </div>

                <div class="rounded-xl border border-[#eadfc9] bg-[#fffdf5] p-5">
                    <h3 class="font-semibold text-[#1b1b18]">Quick Actions</h3>
                    <div class="mt-4 grid grid-cols-1 gap-3">
                        <a href="{{ route('manageproducts') }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-[#e3e3e0] bg-white hover:bg-[#faf7ef]">
                            + Add Product
                        </a>
                        <a href="{{ route('orders') }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-[#e3e3e0] bg-white hover:bg-[#faf7ef]">
                            Process Orders
                        </a>
                        <a href="{{ route('cart') }}"
                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-[#e3e3e0] bg-white hover:bg-[#faf7ef]">
                            View Cart (test)
                        </a>
                    </div>

                    <div class="mt-6 rounded-lg border border-[#eadfc9] bg-white p-4">
                        <div class="text-sm text-[#8a7f6a]">Store status</div>
                        <div class="mt-1 text-[#1b1b18] font-semibold">All systems operational</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>