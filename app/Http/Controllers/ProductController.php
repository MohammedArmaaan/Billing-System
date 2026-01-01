<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductInfo;

class ProductController extends Controller
{
    public function createProduct()
    {
        return view('Product.add_product');
    }

    public function saveProduct(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'product_name' => 'required|string|max:255',
        'product_description' => 'nullable|string',
        'hsn_code' => 'nullable|string|max:255',
        'product_amount' => 'required|numeric',
    ]);

    // Create a new product using the validated data
    $product = new ProductInfo();
    $product->product_name = $validatedData['product_name'];
    $product->product_description = $validatedData['product_description'];
    $product->hsn_code = $validatedData['hsn_code'];
    $product->product_amount = $validatedData['product_amount'];
    $product->save();

    // Redirect back to the product creation form with a success message
    return redirect()->route('productList')->with('success', 'Product created successfully!');
}


    public function productList()
    {
        $products = ProductInfo::all();
        return view('Product.list_product', compact('products'));
    }

    public function editProduct($id)
    {
        $product = ProductInfo::find($id);
        return view('Product.edit_product', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $request = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'hsn_code' => 'nullable|string|max:255',
            'product_amount' => 'required|numeric',
        ]);
        $product = ProductInfo::find($id);
        $product->product_name = $request['product_name'];
        $product->product_description = $request['product_description'];
        $product->hsn_code = $request['hsn_code'];
        $product->product_amount = $request['product_amount'];
        $product->save();

        return redirect()->route('productList')->with('success', 'Product updated successfully!');
    }


    public function getProduct($id)
    {
        $product = ProductInfo::findOrFail($id); // Assuming your product model is named ProductInfo
        return response()->json(['product_amount' => $product->product_amount]);
    }

    public function deleteProduct($id)
    {
        $product = ProductInfo::find($id);
        $product->delete();
        return redirect()->route('productList')->with('success', 'Product deleted successfully!');
    }
}
