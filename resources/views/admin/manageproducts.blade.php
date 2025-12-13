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

    <div class="mb-4">
      <form method="GET" action="{{ route('admin.manageproducts') }}" class="flex items-center gap-2 w-full max-w-md">
        <input name="q" value="{{ request('q') }}" placeholder="Search products by name or SKU" class="w-full px-3 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-300" />
        <button type="submit" class="px-3 py-2 bg-amber-500 text-white rounded">Search</button>
        <a href="{{ route('admin.manageproducts') }}" class="px-3 py-2 border rounded text-gray-600">Clear</a>
      </form>
    </div>

    <div class="mb-8 overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
          <tr>
            <th class="px-4 py-3 font-semibold">ID</th>
            <th class="px-4 py-3 font-semibold">Image</th>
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
              <td class="px-4 py-3">
                @php
                  $imgPath = 'img/p'.$p->id.'.jpg';
                  $publicFile = public_path($imgPath);
                  if (file_exists($publicFile)) {
                      $mime = mime_content_type($publicFile) ?: 'image/jpeg';
                      $data = base64_encode(file_get_contents($publicFile));
                      $dataUrl = 'data:' . $mime . ';base64,' . $data;
                      $thumbSrc = $dataUrl;
                      $modalSrc = $dataUrl;
                    } else {
                      $thumbSrc = asset($imgPath);
                      $modalSrc = asset($imgPath);
                    }
                @endphp
                @if(isset($thumbSrc))
                  <img src="{{ $thumbSrc }}" alt="{{ $p->name }}" class="h-8 w-8 object-cover rounded border border-[#eadfc9] cursor-pointer" onclick="showProductImage({{ json_encode($modalSrc) }})">
                @else
                  <div class="h-8 w-8 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">No</div>
                @endif
              </td>
              <td class="px-4 py-3">{{ $p->name }}</td>
              <td class="px-4 py-3">{{ $p->sku }}</td>
              <td class="px-4 py-3">₱{{ number_format($p->current_price, 2) }}</td>
              <td class="px-4 py-3 text-gray-500">{{ $p->updated_at?->format('Y-m-d H:i') }}</td>
              <td class="px-4 py-3 text-right space-x-2">
                <a href="{{ route('admin.products.edit', $p) }}" 
                   class="px-3 py-1.5 rounded border hover:bg-[#f7f3e6]">Edit</a>
                <form action="{{ route('admin.products.archive', $p) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Archive this product?');">
                  @csrf
                  <button type="submit" class="px-3 py-1.5 rounded border hover:bg-[#fff2f2]">Archive</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-6 text-center text-gray-500">No products yet</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div class="mb-3">
        {{ $products->appends(request()->except('page'))->links('vendor.pagination.tailwind-custom') }}
      </div>
    </div>
    
    <!-- Archived Products -->
    @if(isset($archived) && $archived->count() > 0)
    <div class="mt-8">
      <h3 class="text-lg font-semibold mb-2">Archived Products</h3>
      <div class="overflow-x-auto rounded-xl border border-[#eadfc9] bg-white">
        <table class="min-w-full text-sm">
          <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left">
            <tr>
              <th class="px-4 py-3 font-semibold">ID</th>
              <th class="px-4 py-3 font-semibold">Product</th>
              <th class="px-4 py-3 font-semibold">SKU</th>
              <th class="px-4 py-3 font-semibold">Deleted At</th>
              <th class="px-4 py-3 font-semibold text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#f1e9d6]">
            @foreach($archived as $p)
              <tr class="hover:bg-[#fffdf5]">
                <td class="px-4 py-3 font-semibold">{{ $p->id }}</td>
                <td class="px-4 py-3">{{ $p->name }}</td>
                <td class="px-4 py-3">{{ $p->sku }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $p->deleted_at?->format('Y-m-d H:i') }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                  <form action="{{ route('admin.products.restore', $p->id) }}" method="POST" class="inline">
                    @csrf
                    <button class="px-3 py-1.5 rounded border bg-green-50 text-green-700">Restore</button>
                  </form>
                  <form action="{{ route('admin.products.forceDelete', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1.5 rounded border bg-red-50 text-red-700">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div class="mb-3">{{ $archived->appends(request()->except('archived_page'))->links('vendor.pagination.tailwind-custom') }}</div>
      </div>
    </div>
    @endif
    
    <!-- Product Image Modal -->
    <div id="productImageModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeProductImageModal(event)">
      <div class="bg-white rounded-lg p-4 max-w-2xl w-11/12" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Product Image</h3>
          <button onclick="closeProductImageModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <img id="productModalImage" src="" alt="Product Image" class="w-full rounded max-h-96 object-contain">
      </div>
    </div>

    <script>
      function showProductImage(url) {
        const modal = document.getElementById('productImageModal');
        const img = document.getElementById('productModalImage');
        img.src = url;
        modal.classList.remove('hidden');
      }

      function closeProductImageModal(event) {
        if (event && event.target.id !== 'productImageModal') return;
        document.getElementById('productImageModal').classList.add('hidden');
      }
    </script>
  </main>
</x-app-layout>

