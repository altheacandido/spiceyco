<x-app-layout>
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Orders</h1>
      <div class="flex gap-2">
        <a href="{{ route('admin.orders.create') }}" class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">+ Add New Order</a>
      </div>
    </div>

    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">{{ session('success') }}</div>
    @endif

    {{-- ACTIVE ORDERS --}}
    <div class="mb-8 overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Email</th>
            <th class="px-4 py-3 font-semibold">Product</th>
            <th class="px-4 py-3 font-semibold">Qty</th>
            <th class="px-4 py-3 font-semibold">Price</th>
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
            <td class="px-4 py-3">₱{{ number_format((float)$o->price,2) }}</td>
            <td class="px-4 py-3 font-semibold">₱{{ number_format((float)$o->total,2) }}</td>
            <td class="px-4 py-3">{{ $o->status }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a href="{{ route('admin.orders.edit', $o) }}" class="px-3 py-1.5 rounded border hover:bg-[#f7f3e6]">Edit</a>

              {{-- Archive (POST) --}}
              <form action="{{ route('admin.orders.archived', $o) }}" method="POST" class="inline">
                @csrf
                <button onclick="return confirm('Archive this order?')" class="px-3 py-1.5 rounded border hover:bg-[#fff2f2]">Archive</button>
              </form>

            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No orders yet</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="mb-10">
      {{ $orders->links() }}
    </div>

    {{-- ARCHIVED ORDERS --}}
    <h2 class="text-xl font-bold mb-3">Archived Orders</h2>

    <div class="overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Email</th>
            <th class="px-4 py-3 font-semibold">Product</th>
            <th class="px-4 py-3 font-semibold">Qty</th>
            <th class="px-4 py-3 font-semibold">Price</th>
            <th class="px-4 py-3 font-semibold">Total</th>
            <th class="px-4 py-3 font-semibold">Deleted At</th>
            <th class="px-4 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1e9d6]">
        @forelse($archived as $a)
          <tr class="hover:bg-[#fffdf5]">
            <td class="px-4 py-3 font-semibold">{{ $a->order_number }}</td>
            <td class="px-4 py-3">{{ $a->customer_name }}</td>
            <td class="px-4 py-3">{{ $a->customer_email }}</td>
            <td class="px-4 py-3">{{ $a->product_name }}</td>
            <td class="px-4 py-3">{{ $a->quantity }}</td>
            <td class="px-4 py-3">₱{{ number_format((float)$a->price,2) }}</td>
            <td class="px-4 py-3 font-semibold">₱{{ number_format((float)$a->total,2) }}</td>
            <td class="px-4 py-3">{{ optional($a->deleted_at)->format('Y-m-d H:i') }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              {{-- Restore (POST) --}}
              <form action="{{ route('admin.orders.restore', $a->id) }}" method="POST" class="inline">
                @csrf
                <button onclick="return confirm('Restore this order?')" class="px-3 py-1.5 rounded border hover:bg-[#f0fff4]">Restore</button>
              </form>

              {{-- Delete permanently (DELETE) --}}
              <form action="{{ route('admin.orders.destroy', $a->id) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Delete permanently?')" class="px-3 py-1.5 rounded border hover:bg-[#ffeaea]">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No archived orders</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $archived->appends(request()->except('archived_page'))->links('pagination::bootstrap-4') }}
    </div>
  </main>
</x-app-layout>