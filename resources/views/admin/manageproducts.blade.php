<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin · Products</h2>
  </x-slot>

  @if(session('success'))
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
      <div class="rounded border bg-green-50 px-4 py-2 text-green-700">
        {{ session('success') }}
      </div>
    </div>
  @endif

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Products</h1>
      <div class="flex gap-2">
        <a href="{{ route('admin.products.create') }}" 
           class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">
          + Add New Product
        </a>
      </div>
    </div>

    <div class="mb-8 overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">ID</th>
            <th class="px-4 py-3 font-semibold">Product</th>
            <th class="px-4 py-3 font-semibold">SKU</th>
            <th class="px-4 py-3 font-semibold">Price</th>
            <th class="px-4 py-3 font-semibold">Updated</th>
            <th class="px-4 py-3 font-semibold text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1e9d6]">
          @forelse($products as $p)
            <tr class="hover:bg-[#fffdf5]">
              <td class="px-4 py-3 font-semibold">{{ $p->id }}</td>
              <td class="px-4 py-3">{{ $p->name }}</td>
              <td class="px-4 py-3">{{ $p->sku }}</td>
              <td class="px-4 py-3">₱{{ number_format($p->current_price, 2) }}</td>
              <td class="px-4 py-3 text-gray-500">{{ $p->updated_at?->format('Y-m-d H:i') }}</td>
              <td class="px-4 py-3 text-right space-x-2">
                <a href="{{ route('admin.products.edit', $p) }}" 
                   class="px-3 py-1.5 rounded border hover:bg-[#f7f3e6]">Edit</a>
                <form action="{{ route('admin.products.destroy', $p) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this product?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="px-3 py-1.5 rounded border hover:bg-[#fff2f2]">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-6 text-center text-gray-500">No products yet</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="mb-3">
        {{ $products->links() }}
      </div>
    </div>
  </main>
</x-app-layout>

