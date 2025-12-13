<x-app-layout>
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Orders</h1>
      <a href="#"
         class="inline-flex items-center px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">
        + Add New Order
      </a>
    </div>

    
    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">
        {{ session('success') }}
      </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Email</th>
            <th class="px-4 py-3 font-semibold">Product</th>
            <th class="px-4 py-3 font-semibold">Qty</th>
            <th class="px-4 py-3 font-semibold">Total</th>
            <th class="px-4 py-3 font-semibold">Status</th>
            <th class="px-4 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1e9d6]">
          @forelse($orders as $o)
            <tr class="hover:bg-[#fffdf5]">
              <td class="px-4 py-3 font-semibold">{{ $o->order_number }}</td>
              <td class="px-4 py-3">{{ $o->customer_name }}</td>
              <td class="px-4 py-3">{{ $o->customer_email }}</td>
              <td class="px-4 py-3">{{ $o->product_name }}</td>
              <td class="px-4 py-3">{{ $o->quantity }}</td>
              <td class="px-4 py-3 font-semibold">₱{{ number_format($o->total, 2) }}</td>
              <td class="px-4 py-3">{{ $o->status }}</td>
              <td class="px-4 py-3 text-right">
                <a href="#" class="px-3 py-1.5 rounded border hover:bg-[#f7f3e6]">Edit</a>
                <a href="#" class="px-3 py-1.5 rounded border hover:bg-[#f7f3e6]">Delete</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-4 py-6 text-center text-gray-500">No orders yet</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
  </main>
</x-app-layout>

