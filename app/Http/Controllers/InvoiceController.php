<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Item;
use Illuminate\Http\Request;
use Str;

class InvoiceController extends Controller
{
    public function addToCart(Request $request)
    {
        $item = Item::findOrFail($request->id);

        // Check if stock is available
        if ($item->quantity <= 0) {
            return back()->with('error', 'Barang sudah habis!');
        }

        // Get existing cart or create empty one
        $cart = session()->get('cart', []);

        // If item exists in cart, increase quantity. If not, add new.
        if(isset($cart[$item->id])) {
            $cart[$item->id]['quantity']++;
        } else {
            $cart[$item->id] = [
                "id" => $item->id,
                "name" => $item->name,
                "quantity" => 1,
                "price" => $item->price,
                "category" => $item->category->name,
                "image" => $item->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('invoice.show')->with('success', 'Barang ditambahkan ke faktur!');
    }

    // 2. Show the Invoice/Checkout Page
    public function show()
    {
        $cart = session()->get('cart', []);
        
        // Calculate Total
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('invoices.show', compact('cart', 'total'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|min:10|max:100',
            'postal_code' => 'required|digits:5',
        ]);

        $cart = session()->get('cart');
        if(!$cart) 
            return redirect()->route('items.index');

        $invoice_number = 'INV-' . strtoupper(Str::random(8));
        $total = 0;

        foreach ($cart as $details) {
            $total += $details['price'] * $details['quantity'];

            // Reduce stock in DB
            $item = Item::find($details['id']);
            $item->decrement('quantity', $details['quantity']);
        }

        $invoice = Invoice::create([
            'invoice_number' => $invoice_number,
            'address' => $request->shipping_address,
            'postal_code' => $request->postal_code,
            'total_price' => $total,
        ]);

        session()->forget('cart');

        return redirect()->route('items.index')->with('success', 'Faktur berhasil disimpan! Nomor: ' . $invoice_number);
    }
}
