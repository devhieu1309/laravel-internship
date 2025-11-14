<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // public function index()
    // {
    //     $products = Product::paginate(5);

    //     $data = [
    //         'products' => $products
    //     ];

    //     return view('admin.products.index', $data);
    // }

    public function index(Request $request)
    {
        // Bắt đầu query
        $query = Product::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('name', 'like', "%{$keyword}%"); 
        }

        $products = $query->orderBy('id', 'desc')->paginate(5)->withQueryString();

        $data = [
            'products' => $products
        ];

        // Nếu là AJAX request, trả về partial view
        if ($request->ajax()) {
            return view('admin.products.partial', $data)->render();
        }

        return view('admin.products.index', $data);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        Product::create([
            'name' => $request->validated()['name'],
            'price' => $request->validated()['price'],
            'description' => $request->validated()['description'],
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update([
            'name' => $request->validated()['name'],
            'price' => $request->validated()['price'],
            'description' => $request->validated()['description'],
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // Xóa sản phẩm

        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}
