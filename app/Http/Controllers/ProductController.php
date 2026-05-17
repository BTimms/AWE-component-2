<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Redirect;
use Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $products = Product::orderBy('artist', 'asc')
            ->orderBy('price', 'asc')
            ->paginate(10);
        return view('products', ['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add-product-form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $this->authorize('create', Product::class);
        $product = new Product();
        $product->artist = $request->artist;
        $product->title = $request->title;
        $product->price = $request->price;
        $product->product_type_id = $request->producttype;

        $product->save();
        return redirect()->route('product');

    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $product = Product::find($id);
        return view('product',['product'=>$product]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
       // $product = Product::find($id);
        $this->authorize('edit', $product);
        return view('update-product-form', ['product'=>$product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $user = Auth::user();

        $product->update($request->validated());
        $product->artist = $request->artist;
        $product->title = $request->title;
        $product->price = $request->price;
        $product->product_type_id = $request->producttype;

        if($request->file('file')!=null){
            $imagename =$request->file('file')->store('public/images');
            $product->imagename = str_replace("public/images/"," ",$imagename);
        }
        $product->save();
        return redirect()->route('product');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(["msg"=>"success"]);
    }

    public function __construct() {
        //   $this->authorizeResource(Product::class, 'product');
    }
}
