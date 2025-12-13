<!-- <x-app-layout>
  <main class="max-w-7xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Archived Orders</h1>
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 rounded border hover:bg-gray-50">Back to Orders</a>
    </div>

    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-xl border bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 border-b text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Deleted At</th>
            <th class="px-4 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($orders as $o)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3">{{ $o->order_number }}</td>
              <td class="px-4 py-3">{{ $o->customer_name }}</td>
              <td class="px-4 py-3">{{ $o->deleted_at }}</td>
              <td class="px-4 py-3 text-right space-x-2">
                <form action="{{ route('admin.orders.restore', $o->id) }}" method="POST" class="inline">
                  @csrf
                  <button class="px-3 py-1.5 rounded border hover:bg-gray-100">Restore</button>
                </form>
                <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button onclick="return confirm('Delete forever? This cannot be undone.')" class="px-3 py-1.5 rounded border hover:bg-[#ffeaea]">
                    Delete forever
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Nothing archived</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $orders->links() }}
    </div>
  </main>
</x-app-layout> -->

<x-app-layout>
  <main class="max-w-7xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Archived Orders</h1>
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 rounded border hover:bg-gray-50">Back to Orders</a>
    </div>

    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto rounded-xl border bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 border-b text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Deleted At</th>
            <th class="px-4 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($orders as $o)
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3 font-semibold">{{ $o->order_number }}</td>
              <td class="px-4 py-3">{{ $o->customer_name }}</td>
              <td class="px-4 py-3">{{ $o->deleted_at?->format('Y-m-d H:i') }}</td>
              <td class="px-4 py-3 text-right space-x-2">
                <form action="{{ route('admin.orders.restore', $o) }}" method="POST" class="inline">
                  @csrf
                  <button class="px-3 py-1.5 rounded border hover:bg-gray-100">Restore</button>
                </form>
                <form action="{{ route('admin.orders.destroy', $o) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button onclick="return confirm('Delete forever? This cannot be undone.')" class="px-3 py-1.5 rounded border hover:bg-[#ffeaea]">
                    Delete forever
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Nothing archived</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $orders->links() }}
    </div>
  </main>
</x-app-layout>
