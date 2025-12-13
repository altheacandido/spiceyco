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

<form action="{{ route('admin.orders.update', $order) }}" method="POST" enctype="multipart/form-data"
      class="space-y-4 bg-white p-6 rounded-xl border" novalidate>
  @csrf @method('PUT')

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Customer Name</label>
          <input name="customer_name" value="{{ old('customer_name',$order->customer_name) }}"
                 class="w-full rounded border p-2 @error('customer_name') border-red-500 @enderror">
          @error('customer_name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Customer Email</label>
          <input type="email" name="customer_email" value="{{ old('customer_email',$order->customer_email) }}"
                 class="w-full rounded border p-2 @error('customer_email') border-red-500 @enderror">
          @error('customer_email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Product</label>
          <select name="product_id" class="w-full rounded border p-2 @error('product_id') border-red-500 @enderror">
            @foreach($products as $p)
              <option value="{{ $p->id }}" {{ $order->product_id == $p->id ? 'selected' : '' }}>
                {{ $p->name }} (₱{{ number_format($p->current_price,2) }})
              </option>
            @endforeach
          </select>
          @error('product_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Price</label>
          <input name="price" value="{{ old('price',$order->price) }}"
                 class="w-full rounded border p-2 @error('price') border-red-500 @enderror">
          @error('price')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Quantity</label>
          <input type="number" name="quantity" min="1" value="{{ old('quantity',$order->quantity) }}"
                 class="w-full rounded border p-2 @error('quantity') border-red-500 @enderror">
          @error('quantity')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

           <!-- <div>
          <label class="block text-sm font-medium mb-1">Current Image</label>
          @if($order->image)
            <img src="{{ asset($order->image) }}" alt="" class="w-32 h-32 object-cover mb-2">
          @else
            <p class="text-gray-500 text-sm">No image uploaded.</p>
          @endif
        </div> -->

        <div>
          <label class="block text-sm font-medium mb-1">Upload Image</label>
          <input type="file" name="images[]" multiple accept="image/*"
                class="w-full rounded border p-2 @error('image') border-red-500 @enderror">
          @error('image')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Total</label>
          <input value="₱{{ number_format($order->total,2) }}" class="w-full rounded border p-2 bg-gray-100" disabled>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="status" class="w-full rounded border p-2 @error('status') border-red-500 @enderror">
          @foreach(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'] as $s)
            <option value="{{ $s }}" @selected(old('status')===$s)>{{ $s }}</option>
          @endforeach
        </select>
        @error('status')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

  <div class="flex gap-2">
    <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
    <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 border rounded">Cancel</a>
  </div>
  </form>
  </main>

  {{-- JS red border reset hehe --}}
  <script>
    document.querySelectorAll('input, select').forEach(field => {
      field.addEventListener('input', () => {
        if (field.checkValidity()) {
          field.classList.remove('border-red-500');
        }
      });
    });
  </script>
</x-app-layout>
