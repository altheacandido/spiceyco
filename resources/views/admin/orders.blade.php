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
      <table class="w-full text-sm">
        <thead class="bg-[#fff9e1] border-b border-[#eadfc9] text-left sticky top-0">
          <tr>
            <th class="px-4 py-3 font-semibold">Order #</th>
            <th class="px-4 py-3 font-semibold">Customer</th>
            <th class="px-4 py-3 font-semibold">Email</th>
            <th class="px-4 py-3 font-semibold">Product</th>
            <th class="px-4 py-3 font-semibold">Image</th>
            <th class="px-4 py-3 font-semibold">Qty</th>
            <th class="px-4 py-3 font-semibold">Price</th>
            <th class="px-4 py-3 font-semibold">Total</th>
            <th class="px-4 py-3 font-semibold">Status</th>
            <th class="px-4 py-3 font-semibold text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#f1e9d6]">
          @forelse($orders as $o)
            <tr class="hover:bg-[#fffdf5] align-middle">
              <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ $o->order_number }}</td>
              <td class="px-4 py-3 whitespace-nowrap">{{ $o->customer_name }}</td>
              <td class="px-4 py-3 whitespace-nowrap text-xs">{{ $o->customer_email }}</td>
              <td class="px-4 py-3 whitespace-nowrap">{{ $o->product_name }}</td>
              <td class="px-4 py-3">
                @if($o->images && count(json_decode($o->images, true)) > 0)
                  @php
                    $images = json_decode($o->images, true);
                    $firstImage = $images[0] ?? null;
                  @endphp
                  @if($firstImage)
                    @php
                      $publicPath = public_path($firstImage);
                      // image displayed in the table (uses asset fallback)
                      $imageUrl = asset($firstImage);

                      // modal source: if the file exists in public(), embed as data URL so it always loads
                      if (file_exists($publicPath)) {
                          $mime = mime_content_type($publicPath) ?: 'image/webp';
                          $data = base64_encode(file_get_contents($publicPath));
                          $modalSrc = 'data:' . $mime . ';base64,' . $data;
                      } else {
                          // fallback to trying asset with public/ prefix (for setups serving project root)
                          $modalSrc = asset('public/' . $firstImage);
                      }
                    @endphp
                    <img src="{{ $imageUrl }}" 
                         alt="Order Image" 
                         class="h-8 w-8 object-cover rounded border border-[#eadfc9] hover:scale-150 transition-transform cursor-pointer"
                         onclick="showImageModal({{ json_encode($modalSrc) }})">
                  @endif
                @else
                  <span class="text-gray-400 text-xs">No image</span>
                @endif
              </td>
              <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ $o->quantity }}</td>
              <td class="px-4 py-3 font-semibold whitespace-nowrap">₱{{ number_format($o->price, 2) }}</td>
              <td class="px-4 py-3 font-semibold whitespace-nowrap">₱{{ number_format($o->total, 2) }}</td>
              <td class="px-4 py-3 whitespace-nowrap">
                <span class="inline-block px-3 py-1 rounded text-xs font-medium
                  @if($o->status === 'Processing') bg-blue-100 text-blue-800
                  @elseif($o->status === 'Pending') bg-yellow-100 text-yellow-800
                  @elseif($o->status === 'Delivered') bg-green-100 text-green-800
                  @else bg-gray-100 text-gray-800
                  @endif
                ">
                  {{ $o->status }}
                </span>
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-1 justify-center whitespace-nowrap">
                  <a href="{{ route('admin.orders.edit', $o->id) }}" class="px-2 py-1 text-xs rounded border border-blue-500 text-blue-600 hover:bg-blue-50 transition">Edit</a>
                  <a href="{{ route('admin.orders.show', $o->id) }}" class="px-2 py-1 text-xs rounded border border-gray-400 text-gray-600 hover:bg-gray-50 transition">View</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="px-4 py-6 text-center text-gray-500">No orders yet</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeImageModal(event)">
      <div class="bg-white rounded-lg p-4 max-w-2xl w-11/12" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Order Image</h3>
          <button onclick="closeImageModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <img id="modalImage" src="" alt="Order Image" class="w-full rounded max-h-96 object-contain">
      </div>
    </div>

    <script>
      function showImageModal(imagePath) {
        const modal = document.getElementById('imageModal');
        const img = document.getElementById('modalImage');
        img.src = imagePath;
        modal.classList.remove('hidden');
      }

      function closeImageModal(event) {
        if (event && event.target.id !== 'imageModal') return;
        document.getElementById('imageModal').classList.add('hidden');
      }
    </script>

    <div class="mt-4">{{ $orders->links() }}</div>
  </main>
</x-app-layout>

