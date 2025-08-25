<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('products.index',['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'sku' => 'required|unique:products,sku',
            'price' => 'required|numeric',
            'status' => 'required',
            'images' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()){
            return redirect(route('products.create'))->withErrors($validator)->withInput();
        }

        $product = new Product();
        $product->name = $request ->name;
        $product->sku = $request ->sku;
        $product->price = $request ->price;
        $product->status = $request ->status;
        $product->save();

        if($request->hasFile('image')){
            $image = $request->image;
            $imageName = time().'..'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/products'),$imageName);
            $product->image = $imageName;
            $product->save(); 
        }
   
        return redirect(route('products.index'))->with('success', 'product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', ['product' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $product = Product::findOrFail($id);
         $validator = Validator::make($request->all(),[
            'name' => 'required',
            'sku' => 'required|unique:products,sku,'.$id,    
            'price' => 'required|numeric',
            'status' => 'required',
            'images' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()){
            return redirect(route('products.edit',$product->id))->withErrors($validator)->withInput();
        }

        // $product = new Product();
        $product->name = $request ->name;
        $product->sku = $request ->sku;
        $product->price = $request ->price;
        $product->status = $request ->status;
        $product->save();

        if($request->hasFile('image')){
            $image = $request->image;
            $imageName = time().'..'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/products'),$imageName);
            $product->image = $imageName;
            $product->save(); 
        }
   
        return redirect(route('products.index'))->with('success', 'product created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $product = Product::findOrFail($id);
         
         $product->delete();
         return redirect(route('products.index'))->with('success', 'Product deleted Successfully');
    }
}
