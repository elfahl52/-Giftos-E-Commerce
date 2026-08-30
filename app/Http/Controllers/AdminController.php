<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category', compact('categories'));
    }

    public function add_category()
    {
        return view('admin.add_category');
    }

    public function insert_category(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'category_description' => $request->category_description,
        ]);

        return redirect()->route('admin.view_category')->with('success', 'Category Added Successfully');
    }

    public function edit_category($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }

    public function update_category(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name,
            'category_description' => $request->category_description,
        ]);

        return redirect()->route('admin.view_category')->with('success', 'Category Updated Successfully');
    }

    public function delete_category($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.view_category')->with('success', 'Category Deleted Successfully');
    }

    // ====== Order Methods ======
    public function view_orders()
    {
        $orders = Order::with('user', 'items.product')->latest()->get();
        return view('admin.view_order', compact('orders'));
    }

    public function update_order_status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return redirect()->route('admin.view_orders')
            ->with('success', 'Order status updated ✅');
    }

    public function view_users()
    {
        $users = User::latest()->get();
        return view('admin.view_user', compact('users'));
    }

    public function update_user_role(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.view_users')
                ->with('error', 'You cannot change your own role!');
        }

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.view_users')
            ->with('success', 'User role updated ✅');
    }

    public function delete_user($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.view_users')
                ->with('error', 'You cannot delete your own account!');
        }

        $user->delete();

        return redirect()->route('admin.view_users')
            ->with('success', 'User deleted 🗑️');
    }
}
