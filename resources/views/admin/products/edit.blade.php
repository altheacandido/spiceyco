<x-app-layout>
  <main class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-lg shadow-sm p-6">
      <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

      @php
        $imgPath = 'img/p'.$product->id.'.jpg';
        $publicFile = public_path($imgPath);
        $existingSrc = null;
        if (file_exists($publicFile)) {
            $mime = mime_content_type($publicFile) ?: 'image/jpeg';
            $data = base64_encode(file_get_contents($publicFile));
            $existingSrc = 'data:' . $mime . ';base64,' . $data;
        } else {
            $existingSrc = asset($imgPath);
        }
      @endphp

      <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @if($errors->any())
          <div class="rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-disc pl-5">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
          <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-300" required>
        </div>

        <div>
          <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
          <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-300" required>
        </div>

        <div>
          <label for="current_price" class="block text-sm font-medium text-gray-700">Price</label>
          <input id="current_price" type="number" step="0.01" name="current_price" value="{{ old('current_price', $product->current_price) }}" class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-300" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Image (optional - upload to replace)</label>
          <div class="mt-1 flex items-center gap-3">
            <label for="image" class="cursor-pointer inline-flex items-center px-3 py-2 rounded-md border border-gray-300 bg-white text-sm text-gray-700 hover:bg-gray-50">
              Choose file
            </label>
            <div class="text-sm text-gray-500" id="fileName">No file chosen</div>
          </div>
          <input id="image" type="file" name="image" accept="image/*" class="sr-only" onchange="handleFileSelect(event)">
          <div class="mt-3">
            <img id="previewImage" src="{{ $existingSrc }}" alt="Preview" class="{{ $existingSrc ? '' : 'hidden' }} max-h-48 rounded border border-gray-200 object-contain">
          </div>
        </div>

        <div class="flex items-center justify-end gap-3">
          <a href="{{ route('admin.manageproducts') }}" class="px-4 py-2 rounded-md border bg-white text-gray-700 hover:bg-gray-50">Cancel</a>
          <button type="submit" class="px-4 py-2 rounded-md bg-green-600 text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-amber-300">Save</button>
        </div>
      </form>
    </div>

    <script>
      function handleFileSelect(e) {
        const input = e.target;
        const file = input.files && input.files[0];
        const fileNameEl = document.getElementById('fileName');
        const preview = document.getElementById('previewImage');
        if (file) {
          fileNameEl.textContent = file.name;
          const reader = new FileReader();
          reader.onload = function(ev) {
            preview.src = ev.target.result;
            preview.classList.remove('hidden');
          }
          reader.readAsDataURL(file);
        } else {
          fileNameEl.textContent = 'No file chosen';
          preview.classList.add('hidden');
        }
      }
      document.querySelector('label[for="image"]').addEventListener('click', function(){ document.getElementById('image').click(); });
    </script>
  </main>
</x-app-layout>
