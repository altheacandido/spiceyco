<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Order;

class ShopOrderController extends Controller
{
    /* ------------------------- Utils ------------------------- */
    private function parseMoney(string $value): float
    {
        // Accept "₱1,234.56" or "1234.56"
        $clean = preg_replace('/[^\d.]/', '', $value);
        return (float) $clean;
    }

    /* -------------------- Public: /shop/order -------------------- */
    // Handles order submission from the public shop (outside auth)
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name'   => ['required','string','max:255'],
            'price'          => ['required','string'],
            'customer_name'  => ['required','string','max:255'],
            'customer_email' => ['required','email','max:255'],
            'quantity'       => ['required','integer','min:1'],
        ]);

        $unit  = $this->parseMoney($data['price']);
        $total = $unit * (int) $data['quantity'];

        $order = Order::create([
            'order_number'   => 'TEMP',
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_name'   => $data['product_name'],
            'quantity'       => (int) $data['quantity'],
            'price'          => $unit,
            'total'          => $total,
            'status'         => 'Pending',
        ]);

        $order->update([
            'order_number' => 'SPC-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        ]);

        return back()->with('success', 'Order placed! Order # '.$order->order_number);
    }

    /* ------------------------ Admin: pages ------------------------ */
    public function index()
    {
        // Active orders
        $orders = Order::latest()->paginate(10);

        // Archived orders (separate paginator + query param to avoid collisions)
        $archived = Order::onlyTrashed()
            ->latest('deleted_at')
            ->paginate(10, ['*'], 'archived_page');

        return view('admin.orders.index', compact('orders', 'archived'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /* -------------------- Admin: create/store -------------------- */
    // POST /admin/orders
    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'customer_name'  => ['required','string','max:255'],
            'customer_email' => ['required','email','max:255'],
            'product_name'   => ['required','string','max:255'],
            'quantity'       => ['required','integer','min:1'],
            'price'          => ['required','string'],
            'status'         => ['required', Rule::in(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'])],
        ]);

        $unit  = $this->parseMoney($data['price']);
        $total = $unit * (int) $data['quantity'];

        $order = Order::create([
            'order_number'   => 'TEMP',
            'customer_name'  => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'product_name'   => $data['product_name'],
            'quantity'       => (int) $data['quantity'],
            'price'          => $unit,
            'total'          => $total,
            'status'         => $data['status'],
        ]);

        $order->update([
            'order_number' => 'SPC-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        ]);

        return redirect()->route('admin.orders.index')->with('success','Order created!');
    }

    /* -------------------------- Admin: update -------------------------- */
    // PUT /admin/orders/{order}
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_name'  => ['sometimes','required','string','max:255'],
            'customer_email' => ['sometimes','required','email','max:255'],
            'product_name'   => ['sometimes','required','string','max:255'],
            'quantity'       => ['sometimes','required','integer','min:1'],
            'price'          => ['sometimes','required','string'],
            'status'         => ['sometimes','required', Rule::in(['Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'])],
        ]);

        $updates = $data;

        if (array_key_exists('price', $updates)) {
            $updates['price'] = $this->parseMoney($updates['price']);
        }

        $qty   = array_key_exists('quantity', $updates) ? (int) $updates['quantity'] : (int) $order->quantity;
        $price = array_key_exists('price', $updates)     ? (float) $updates['price']   : (float) $order->price;

        if (array_key_exists('quantity', $updates) || array_key_exists('price', $updates)) {
            $updates['total'] = $qty * $price;
        }

        $order->update($updates);

        return redirect()->route('admin.orders.edit', $order)->with('success', 'Order updated!');
    }

    /* --------- Admin: archive / list archived / restore / destroy --------- */
    // POST /admin/orders/{order}/archive
    public function archived(Order $order)
    {
        $order->delete(); // Soft delete
        return back()->with('success', 'Order archived.');
    }

    // GET /admin/orders/archived (kept if you want a separate page)
    public function archivedList()
    {
        $orders = Order::onlyTrashed()->latest('deleted_at')->paginate(10);
        return view('admin.orders.archived', compact('orders'));
    }

    // POST /admin/orders/{id}/restore
    public function restore($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);
        $order->restore();
        return back()->with('success', 'Order restored.');
    }

    // DELETE /admin/orders/{id}
    public function destroy($id)
    {
        // Works for both active and archived
        $order = Order::withTrashed()->findOrFail($id);
        $order->forceDelete(); // permanent delete
        return back()->with('success', 'Order permanently deleted.');
    }
}
