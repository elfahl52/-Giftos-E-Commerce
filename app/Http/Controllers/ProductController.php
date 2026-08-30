<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.view_product', compact('products'));
    }

    public function add_product()
    {
        $categories = Category::all();
        return view('admin.add_product', compact('categories'));
    }

    public function insert_product(Request $request)
    {
        $request->validate([
            'product_name'        => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
            'quantity'            => 'required|integer|min:0',
            'category_id'         => 'required|exists:categories,id',
            'product_image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $image_name = null;

        if ($request->hasFile('product_image')) {
            $image       = $request->file('product_image');
            $image_name  = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $image_name);
        }

        Product::create([
            'product_name'        => $request->product_name,
            'product_description' => $request->product_description,
            'price'               => $request->price,
            'quantity'            => $request->quantity,
            'category_id'         => $request->category_id,
            'product_image'       => $image_name,
        ]);

        return redirect()->route('admin.view_product')
                         ->with('success', 'Product added successfully ✅');
    }

    public function edit_product($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit_product', compact('product', 'categories'));
    }

    public function update_product(Request $request, $id)
    {
        $request->validate([
            'product_name'  => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:0',
            'category_id'   => 'required|exists:categories,id',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data    = $request->except('product_image');

        if ($request->hasFile('product_image')) {
            if ($product->product_image && File::exists(public_path('images/products/' . $product->product_image))) {
                File::delete(public_path('images/products/' . $product->product_image));
            }

            $image              = $request->file('product_image');
            $image_name         = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $image_name);
            $data['product_image'] = $image_name;
        }

        $product->update($data);

        return redirect()->route('admin.view_product')
                         ->with('success', 'Product updated successfully ✅');
    }

    public function delete_product($id)
    {
        $product = Product::findOrFail($id);

        if ($product->product_image && File::exists(public_path('images/products/' . $product->product_image))) {
            File::delete(public_path('images/products/' . $product->product_image));
        }

        $product->delete();

        return redirect()->route('admin.view_product')
                         ->with('success', 'Product deleted successfully 🗑️');
    }
}
