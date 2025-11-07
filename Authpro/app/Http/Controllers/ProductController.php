<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    //
  public function index(){
    $products = Product::orderBy("created_at","desc")->get();
    return view('products.index',['products'=>$products]);
  }

  public function create(){
    return view('products.create');
  }

  public function store(Request $request){
  $validator=Validator::make($request->all(),[
      'name' => 'required|string|max:255',
      'sku' => 'required|unique:products,sku',
      'price' => 'required|numeric',
      'status' => 'required|in:active,inactive',
      'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
  ]);

  if ($validator->fails()) {
     return redirect()->route('products.create')->withErrors($validator)->withInput();

  }
  $product = new Product();
  $product->name = $request->name;
  $product->sku = $request->sku;
  $product->price = $request->price;
  $product->status = $request->status;
   $product->save();

if($request->hasFile('image')){
    $image = $request->image;
    $imageName = time().'.'.$image->getClientOriginalExtension();
    $image->move(public_path('uploads/products'), $imageName);
    $product->image = $imageName;
    $product->save();
}

  return redirect()->route('products.index')->with('success', 'Product created successfully.');

  // Store the product
  }
  public function edit($id){
    $product = Product::findOrFail($id);
   return view('products.edit',['product'=>$product]);
}


///////////////

public function update(Request $request, $id){
      $product = Product::findOrFail($id);
       $oldimage = $product->image;


     $validator=Validator::make($request->all(),[
      'name' => 'required|string|max:255',
      'sku' => 'required|unique:products,sku,'.$product->id,
      'price' => 'required|numeric',
      'status' => 'required|in:active,inactive',
      'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
  ]);

  if ($validator->fails()) {
     return redirect()->route('products.edit', $product->id)->withErrors($validator)->withInput();

  }

  $product->name = $request->name;
  $product->sku = $request->sku;
  $product->price = $request->price;
  $product->status = $request->status;
   $product->save();

if($request->hasFile('image')){

 if($oldimage!=null && file_exists(public_path('uploads/products/'.$oldimage))){
    File::delete(public_path('uploads/products/'.$oldimage));
 }

    $image = $request->image;
    $imageName = time().'.'.$image->getClientOriginalExtension();
    $image->move(public_path('uploads/products'), $imageName);
    $product->image = $imageName;
    $product->save();
}

  return redirect()->route('products.index')->with('success', 'Product updated successfully.');

}


/////////
public function destroy($product){
    $product = Product::findOrFail($product);

    if($product->image != null && File::exists(public_path('uploads/products/'.$product->image))){
        File::delete(public_path('uploads/products/'.$product->image));
    }
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
}

}
