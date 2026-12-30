<?php

namespace App\Http\Controllers;

use App\Models\Admin\Product;

use App\Models\Admin\Category;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(3);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->input('name');
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->category_id = $request->category;
        $product->description = $request->input('description');
        if ($request->hasFile('image')) {
            $request->validate(['image' => 'image|max:2048']);
            $product->image = $request->file('image')->store('products', 'public');
        }
        $product->save();

        return redirect()->back();
    }

    public function edit($id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        $category_name = Category::where('id', $product->category_id)->first();
        return view('admin.products.edit', compact('product', 'categories', 'category_name'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->category_id = $request->category;
        $product->description = $request->description;
        if ($request->hasFile('image')) {
            $request->validate(['image' => 'image|max:2048']);
            $product->image = $request->file('image')->store('products', 'public');
        }
        $product->save();

        return redirect('products');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('products');
    }
    public function show(Product $product)
    {
        //
    }
}
