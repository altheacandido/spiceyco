<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $q = trim($request->query('q', ''));
        $query = Product::query();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->orderBy('id', 'asc')->paginate(8)->withQueryString();
        $archived = Product::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(5, ['*'], 'archived_page');

        return view('admin.manageproducts', compact('products', 'archived'));
    }


    public function create()  { return view('admin.products.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'sku'           => ['required','string','max:100','unique:products,sku'],
            'current_price' => ['required','numeric','min:0'],
            'image'         => ['nullable','image','mimes:jpeg,png,jpg,webp','max:4096'],
        ]);
        $product = Product::create($data);

        if ($request->hasFile('image')) {
            $img = $request->file('image');
            $filename = 'p' . $product->id . '.jpg';
            $path = public_path('img/' . $filename);
            if (!is_dir(public_path('img'))) mkdir(public_path('img'), 0777, true);

                // Prefer the ImageManager->gd() API (same as ShopOrderController), fallback to static API, then to move
            if (class_exists('\Intervention\Image\ImageManager')) {
                $image = \Intervention\Image\ImageManager::gd()
                    ->read($img)
                    ->scaleDown(width: 800, height: 800);

                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManager::gd()->read($watermarkPath)->scaleDown(width: 80);
                    $image->place($watermark, 'bottom-right', 15, 15);
                }

                $image->save($path, quality: 85);

            } elseif (class_exists('\Intervention\Image\ImageManagerStatic')) {
                $image = \Intervention\Image\ImageManagerStatic::make($img)->fit(800, 800, function ($constraint) {
                    $constraint->upsize();
                });

                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManagerStatic::make($watermarkPath)->resize(80, null, function ($c) {
                        $c->aspectRatio();
                        $c->upsize();
                    });
                    $image->insert($watermark, 'bottom-right', 15, 15);
                }

                $image->save($path, 85);

            } else {
                // fallback: move uploaded file and let browser handle resizing
                $img->move(public_path('img'), $filename);
            }
        }

        return redirect()->route('admin.manageproducts')->with('success','Product created.');
    }

    public function edit(\App\Models\Product $product)   { return view('admin.products.edit', compact('product')); }

    public function update(Request $request, \App\Models\Product $product)
    {
        $data = $request->validate([
            'name'          => ['required','string','max:255'],
            'sku'           => ['required','string','max:100','unique:products,sku,'.$product->id],
            'current_price' => ['required','numeric','min:0'],
            'image'         => ['nullable','image','mimes:jpeg,png,jpg,webp','max:4096'],
        ]);
        $product->update($data);

        if ($request->hasFile('image')) {
            $img = $request->file('image');
            $filename = 'p' . $product->id . '.jpg';
            $path = public_path('img/' . $filename);
            if (!is_dir(public_path('img'))) mkdir(public_path('img'), 0777, true);

                if (class_exists('\Intervention\Image\ImageManager')) {
                    $image = \Intervention\Image\ImageManager::gd()
                        ->read($img)
                        ->scaleDown(width: 800, height: 800);

                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManager::gd()->read($watermarkPath)->scaleDown(width: 60);
                    $image->place($watermark, 'bottom-right', 10, 10);
                }

                $image->save($path, quality: 85);

            } elseif (class_exists('\Intervention\Image\ImageManagerStatic')) {
                $image = \Intervention\Image\ImageManagerStatic::make($img)->fit(800, 800, function ($constraint) {
                    $constraint->upsize();
                });

                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManagerStatic::make($watermarkPath)->resize(60, null, function ($c) {
                        $c->aspectRatio();
                        $c->upsize();
                    });
                    $image->insert($watermark, 'bottom-right', 10, 10);
                }

                $image->save($path, 85);

            } else {
                $img->move(public_path('img'), $filename);
            }
        }

        return redirect()->route('admin.manageproducts')->with('success','Product updated.');
    }

    public function destroy(\App\Models\Product $product)
    {
        // soft-delete (archive)
        $product->delete();
        return redirect()->route('admin.manageproducts')->with('success','Product archived.');
    }

    // Archive via POST (helper route)
    public function archived(\App\Models\Product $product)
    {
        $product->delete();
        return redirect()->route('admin.manageproducts')->with('success','Product archived.');
    }

    // Permanently delete
    public function forceDelete($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        if ($product->trashed()) {
            // delete image file if exists
            $img = public_path('img/p' . $product->id . '.jpg');
            if (file_exists($img)) unlink($img);
            $product->forceDelete();
            return redirect()->route('admin.manageproducts')->with('success','Product permanently deleted.');
        }
        return redirect()->route('admin.manageproducts')->with('error','Product is not archived.');
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route('admin.manageproducts')->with('success','Product restored.');
    }
}
