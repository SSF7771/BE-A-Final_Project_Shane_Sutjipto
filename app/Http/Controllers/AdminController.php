<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Storage;

class AdminController extends Controller
{
    public function index()
    {
        // Fetch all items from the database
        $items = Item::with('category')->get();

        return view('items.index', compact('items'));
    }

    public function adminIndex()
    {
        $items = Item::with('category')->get();
        return view('admin.index', compact('items')); // Private Admin View
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('admin.edit', compact('item', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:5|max:80',
            'price' => 'required|integer',
            'quantity' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle File Upload
        $extension = $request->file('image')->getClientOriginalExtension();
        $fileName = time() . '.' . $extension;
        $path = $request->file('image')->storeAs('items', $fileName, 'public');

        Item::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $path, // This saves "items/filename.jpg"
        ]);

        return redirect()->route('admin.index')->with('success', 'Item added successfully!');
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:5|max:80',
            'price' => 'required|integer',
            'quantity' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('image');

        // Check if a new image was uploaded
        if ($request->hasFile('image')) {
            // Delete the old image file from storage
            if ($item->image)
                Storage::disk('public')->delete($item->image);

            // Upload the new image
            $extension = $request->file('image')->getClientOriginalExtension();
            $fileName = time() . '.' . $extension;
            $path = $request->file('image')->storeAs('items', $fileName, 'public');

            $data['image'] = $path;
        } else {
            // Keep the old image path if no new file is uploaded
            $data['image'] = $item->image;
        }

        $item->update($data);

        return redirect()->route('admin.index')->with('success', 'Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        // Delete the file from the folder
        if ($item->image)
            Storage::disk('public')->delete($item->image);

        // Delete the database record
        $item->delete();

        return redirect()->route('admin.index')->with('success', 'Item deleted successfully!');
    }
}
