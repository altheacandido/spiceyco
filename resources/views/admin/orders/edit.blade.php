<x-app-layout>
  <main class="max-w-2xl mx-auto p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-xl font-bold">Edit Order</h1>
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 border rounded hover:bg-gray-50">Back</a>
    </div>

    @if(session('success'))
      <div class="mb-4 rounded border bg-green-50 px-4 py-2 text-green-700">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="mb-4 rounded border bg-red-50 px-4 py-2 text-red-700">
        <ul class="list-disc ml-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
      </div>
    @endif

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl border">
      @csrf @method('PUT')

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Customer Name</label>
          <input name="customer_name" value="{{ old('customer_name',$order->customer_name) }}" class="w-full rounded border p-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Customer Email</label>
          <input type="email" name="customer_email" value="{{ old('customer_email',$order->customer_email) }}" class="w-full rounded border p-2">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Product</label>
          <input name="product_name" value="{{ old('product_name',$order->product_name) }}" class="w-full rounded border p-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Quantity</label>
            <input type="number" name="quantity" min="1" value="{{ old('quantity',$order->quantity) }}" class="w-full rounded border p-2">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Price</label>
            <input name="price" value="{{ old('price', number_format((float)$order->price,2)) }}" class="w-full rounded border p-2">
          </div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="status" class="w-full rounded border p-2">
          @foreach(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'] as $s)
            <option value="{{ $s }}" @selected(old('status',$order->status)===$s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex gap-2">
        <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
        <form action="{{ route('admin.orders.archived', $order) }}" method="POST" class="inline">
          @csrf
          <button onclick="return confirm('Archive this order?')" class="px-4 py-2 border rounded">Archive</button>
        </form>
      </div>
    </form>
  </main>
</x-app-layout>
