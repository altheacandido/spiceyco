<x-app-layout>
  <main class="max-w-2xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-xl font-bold">Order Details</h1>
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 border rounded hover:bg-gray-50">Back</a>
    </div>

    <div class="bg-white p-6 rounded-xl border">
      <dl class="grid grid-cols-2 gap-4">
        <dt class="text-gray-600">Order #</dt>
        <dd class="font-semibold">{{ $order->order_number }}</dd>

        <dt class="text-gray-600">Customer</dt>
        <dd>{{ $order->customer_name }}</dd>

        <dt class="text-gray-600">Email</dt>
        <dd>{{ $order->customer_email }}</dd>

        {{-- Product Info --}}
        <dt class="text-gray-600">Product ID</dt>
        <dd>{{ $order->product_id }}</dd>

        <dt class="text-gray-600">Product Name</dt>
        <dd>
          {{-- Prefer the snapshot product_name, but fall back to relation if available --}}
          {{ $order->product_name ?? $order->product->name ?? 'N/A' }}
        </dd>

        <dt class="text-gray-600">Quantity</dt>
        <dd>{{ $order->quantity }}</dd>

        <dt class="text-gray-600">Price</dt>
        <dd>₱{{ number_format((float)$order->price,2) }}</dd>

        <dt class="text-gray-600">Total</dt>
        <dd class="font-semibold">₱{{ number_format((float)$order->total,2) }}</dd>

        <dt class="text-gray-600">Status</dt>
        <dd>{{ $order->status }}</dd>
      </dl>

      <div class="mt-4">
        <a href="{{ route('admin.orders.edit',$order) }}" class="px-4 py-2 rounded border hover:bg-gray-50">Edit</a>
      </div>
    </div>
  </main>
</x-app-layout>
