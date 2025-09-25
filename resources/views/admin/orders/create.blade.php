<x-app-layout>
  <main class="max-w-2xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-xl font-bold">Add Order</h1>
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 border rounded hover:bg-gray-50">Back</a>
    </div>

    @if($errors->any())
      <div class="mb-4 rounded border bg-red-50 px-4 py-2 text-red-700">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl border">
      @csrf
      <div>
        <label class="block text-sm font-medium mb-1">Customer Name</label>
        <input name="customer_name" class="w-full rounded border p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Customer Email</label>
        <input type="email" name="customer_email" class="w-full rounded border p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Product</label>
        <input name="product_name" class="w-full rounded border p-2" required>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Quantity</label>
          <input type="number" name="quantity" min="1" class="w-full rounded border p-2" required>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Price (e.g., ₱1,234.56)</label>
          <input name="price" class="w-full rounded border p-2" required>
        </div>
      </div>
      <div class="flex gap-2">
        <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border rounded">Cancel</a>
      </div>
    </form>
  </main>
</x-app-layout>
