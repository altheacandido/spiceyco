<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin · Products</h2>
    </x-slot>

    @php
        $rows = [
            ['id'=>101,'name'=>'Strawberry Maxine Heatabale Plush','price'=>'₱2,932.75','stock'=>42,'active'=>true,'updated'=>'2025‑08‑24 14:22'],
            ['id'=>102,'name'=>'Tangerine Maxine Heatabale Plush','price'=>'₱2,932.75','stock'=>10,'active'=>true,'updated'=>'2025‑08‑20 10:11'],
            ['id'=>103,'name'=>'Summer Printables Pack','price'=>'₱351.93','stock'=>999,'active'=>true,'updated'=>'2025‑08‑18 09:03'],
            ['id'=>104,'name'=>'Route Shipping Protection','price'=>'From ₱57.48','stock'=>0,'active'=>false,'updated'=>'2025‑08‑10 19:40'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <input class="w-64 rounded-md border-gray-300 focus:border-gray-400 focus:ring-0" type="text" placeholder="Search…">
                        <select class="rounded-md border-gray-300 focus:border-gray-400 focus:ring-0">
                            <option value="">All</option><option value="1">Active</option><option value="0">Inactive</option>
                        </select>
                    </div>
                    <a href="#" class="px-3 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700">New Product</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left bg-gray-50">
                                <th class="py-2 pr-4">ID</th>
                                <th class="py-2 pr-4">Name</th>
                                <th class="py-2 pr-4">Price</th>
                                <th class="py-2 pr-4">Stock</th>
                                <th class="py-2 pr-4">Active</th>
                                <th class="py-2 pr-4">Updated</th>
                                <th class="py-2 pr-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $r)
                                <tr class="border-t">
                                    <td class="py-2 pr-4">{{ $r['id'] }}</td>
                                    <td class="py-2 pr-4">{{ $r['name'] }}</td>
                                    <td class="py-2 pr-4">{{ $r['price'] }}</td>
                                    <td class="py-2 pr-4">{{ $r['stock'] }}</td>
                                    <td class="py-2 pr-4">
                                        @if($r['active'])
                                            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-green-100 text-green-700">Yes</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 text-xs rounded bg-red-100 text-red-700">No</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4 text-gray-500">{{ $r['updated'] }}</td>
                                    <td class="py-2 pr-4">
                                        <div class="flex items-center gap-3">
                                            <a href="#" class="text-indigo-600 hover:underline">Edit</a>
                                            <a href="#" class="text-red-600 hover:underline">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-xs text-gray-500">Showing {{ count($rows) }} of {{ count($rows) }} items</div>
            </div>
        </div>
    </div>
</x-app-layout>