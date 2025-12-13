<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Order;
use App\Models\Product;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ShopOrderController extends Controller
{
    private function parseMoney(string $value): float
    {
        $clean = preg_replace('/[^\d.]/', '', $value);
        return (float) $clean;
    }

    /* ============================
       STORE (Guest order creation)
    ============================ */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'customer_name'  => ['required', 'string', 'min:3', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
            'customer_email' => ['required', 'email', 'max:255'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'images'         => ['required', 'array'],
            'images.*'       => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'customer_name.regex' => 'The customer name must not contain numbers or symbols.',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $unit    = $product->current_price;
        $total   = $unit * (int) $data['quantity'];

        // Upload images
        $upload_path = 'images/orders/';
        $imagePaths = [];
        $watermark = public_path('img/spiceylogo.png');

        if (!is_dir(public_path($upload_path))) {
            mkdir(public_path($upload_path), 0777, true);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $upload) {
                $filename = 'Order_' . hexdec(uniqid()) . '.webp';

                // Resize & add watermark image
                $image = \Intervention\Image\ImageManager::gd()
                    ->read($upload)
                    ->scaleDown(width: 800, height: 800);

                // Add watermark image (place it at bottom-right with opacity)
                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManager::gd()->read($watermarkPath)->scaleDown(width: 80);
                    $image->place($watermark, 'bottom-right', 15, 15);
                }

                $image->save(public_path($upload_path . $filename), quality: 85);

                $imagePaths[] = $upload_path . $filename;
            }
        }

        $order = Order::create([
            'order_number'   => 'TEMP',
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'quantity'       => (int)$data['quantity'],
            'price'          => $unit,
            'total'          => $total,
            'status'         => 'Pending',
            'images'         => json_encode($imagePaths),
        ]);

        $order->update([
            'order_number' => 'SPC-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        ]);

        return back()->with('success', 'Order placed! Order # ' . $order->order_number);
    }

    /* ============================
       INDEX (List all orders)
    ============================ */
    public function index()
    {
        $orders = Order::with('product')->latest()->paginate(5);
        $archived = Order::onlyTrashed()
            ->with('product')
            ->latest('deleted_at')
            ->paginate(5, ['*'], 'archived_page');

        return view('admin.orders.index', compact('orders', 'archived'));
    }

    /* CREATE ORDER FORM */
    public function create()
    {
        $products = Product::all();
        return view('admin.orders.create', compact('products'));
    }

    /* SHOW DISPLAY */
    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    /* EDIT FORM */
    public function edit(Order $order)
    {
        $products = Product::all();
        return view('admin.orders.edit', compact('order', 'products'));
    }

    /* ============================
       SHOP (Guest product listing)
    ============================ */
    public function shop()
    {
        $q = trim(request()->query('q', ''));
        $query = Product::query();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->orderBy('id', 'asc')->paginate(12)->withQueryString();
        return view('guest.shop', compact('products'));
    }

    /* ============================
       ADMIN STORE (Create Order)
    ============================ */
    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'product_id'     => ['required', 'exists:products,id'],
            'customer_name'  => ['required', 'string', 'min:3', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
            'customer_email' => ['required', 'email', 'max:255'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'status'         => ['required', Rule::in(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'])],
            'images'         => ['required', 'array'],
            'images.*'       => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $unit    = $product->current_price;
        $total   = $unit * (int)$data['quantity'];

        $upload_path = 'images/orders/';
        $imagePaths = [];

        if (!is_dir(public_path($upload_path))) {
            mkdir(public_path($upload_path), 0777, true);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $upload) {
                $filename = 'Order_' . hexdec(uniqid()) . '.webp';

                $image = \Intervention\Image\ImageManager::gd()
                    ->read($upload)
                    ->scaleDown(width: 400, height: 400);

                // Add watermark image
                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManager::gd()->read($watermarkPath)->scaleDown(width: 60);
                    $image->place($watermark, 'bottom-right', 10, 10);
                }

                $image->save(public_path($upload_path . $filename), quality: 80);

                $imagePaths[] = $upload_path . $filename;
            }
        }

        $order = Order::create([
            'order_number'   => 'TEMP',
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'quantity'       => (int)$data['quantity'],
            'price'          => $unit,
            'total'          => $total,
            'status'         => $data['status'],
            'images'         => json_encode($imagePaths),
        ]);

        $order->update([
            'order_number' => 'SPC-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Order created!');
    }

    /* ============================
       UPDATE (Admin updates order)
    ============================ */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'product_id'     => ['required','exists:products,id'],
            'customer_name'  => ['required','string','min:3','max:255','regex:/^[A-Za-z\s]+$/'],
            'customer_email' => ['required','email','max:255'],
            'quantity'       => ['required','integer','min:1'],
            'status'         => ['required', Rule::in(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'])],
            'images'         => ['nullable','array'],
            'images.*'       => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $unit    = $product->current_price;
        $total   = $unit * (int)$data['quantity'];

        $upload_path = 'images/orders/';
        $imagePaths = json_decode($order->images, true) ?? [];

        if (!is_dir(public_path($upload_path))) {
            mkdir(public_path($upload_path), 0777, true);
        }

        if ($request->hasFile('images')) {
            // Optional: delete old images if you want to replace them
            // foreach ($imagePaths as $old) {
            //     if (file_exists(public_path($old))) unlink(public_path($old));
            // }

            $imagePaths = []; // Uncomment above and keep this if replacing old ones

            foreach ($request->file('images') as $image) {
                $filename = 'Order_' . hexdec(uniqid()) . '.webp';

                $img = \Intervention\Image\ImageManager::gd()
                    ->read($image)
                    ->scaleDown(width: 800, height: 800);

                // Add watermark image
                $watermarkPath = public_path('images/spiceylogo.png');
                if (file_exists($watermarkPath)) {
                    $watermark = \Intervention\Image\ImageManager::gd()->read($watermarkPath)->scaleDown(width: 80);
                    $img->place($watermark, 'bottom-right', 15, 15);
                }

                $img->save(public_path($upload_path . $filename), quality: 85);

                $imagePaths[] = $upload_path . $filename;
            }
        }

        $order->update([
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'quantity'       => (int)$data['quantity'],
            'price'          => $unit,
            'total'          => $total,
            'status'         => $data['status'],
            'images'         => json_encode($imagePaths),
        ]);

        return redirect()->route('admin.orders.edit', $order)
            ->with('success', 'Order updated successfully!');
    }

    /* ARCHIVE, RESTORE, DESTROY */
    public function archived(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order archived.');
    }

    public function archivedList()
    {
        $orders = Order::onlyTrashed()->with('product')->latest('deleted_at')->paginate(5);
        return view('admin.orders.archived', compact('orders'));
    }

    public function restore($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();
        return back()->with('success', 'Order restored.');
    }

    public function destroy($id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        $order->forceDelete();
        return back()->with('success', 'Order permanently deleted.');
    }
}
