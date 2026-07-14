<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductStoreRequest;
Use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ProductController extends Controller
{
     public function index()
    {
        confirmDelete('Delete this product ?','Data will be deleted permanently');
        $products = Product::with('category:id,category_name')->select('id','product_name','slug','category_id','description','image','is_active')->get()->map(function($q){$q->image = asset('storage/product/'.$q->image);
        return $q;
        });
        return view('product.index', compact('products'));
    }
     public function create()
    {
      return view('product.create');
    }

    public function store(ProductStoreRequest $request) 
    {
      // dd($request->all());
      $productName = $request->product_name;
      $CategoryId = $request->category_id;
      $slug = Str::slug($request->product_name);
      $image = $request->file('image');
      $fileName = $slug . '.' .$image->getClientOriginalExtension();
      $description = $request->description;
      $is_active = $request->is_active ?? false;
      $variants = json_decode($request->variants, true);

      $product = Product::create([
        'product_name' => $productName,
        'category_id' => $CategoryId,
        'slug' => $slug,
        'image' => $fileName,
        'description' => $description,
        'is_active' => $is_active,

      ]);
      //simpan gambar
      Storage::disk('public')->putFileAs('product', $image, $fileName);
      // 1. Decode JSON string dari request menjadi array
      $variants = json_decode($request->variants, true) ?? [];

      // 2. Buang key 'id' agar tidak bentrok dengan auto-increment database
      $cleanedVariants = array_map(function ($variant) {
          unset($variant['id']); 
          return $variant;
      }, $variants);

      // 3. Simpan ke database
      if (!empty($cleanedVariants)) {
          $product->variants()->createMany($cleanedVariants);
      }

            toast()->success('Product created succesfully');
            return redirect()->route('data-product.index');

    }

    public function edit($id)
    {
      $product = Product::with('variants')->findOrFail($id);
      //dd($product);
      $product->image  = asset('storage/product/' . $product->image);
      return view ('product.edit', compact('product'));
    }

    public function update(ProductUpdateRequest $request,$id)
      {
          $product = Product::findOrFail($id);
          $productName = $request->product_name;
          $categoryId = $request->category_id;
          $slug = Str::slug($request->product_name);
          $image = $request->file('image');
          $description = $request->description;
          $is_active = $request->is_active ?? false;
          
          // Ambil variants, pastikan dicode dengan benar atau fallback ke array kosong
          $variants = is_string($request->variants) ? json_decode($request->variants, true) : $request->variants;

          // Update product
          $product->update([
              'product_name' => $productName,
              'category_id' => $categoryId,
              'slug' => $slug,
              'description' => $description,
              'is_active' => $is_active,
          ]);

          if ($image){
              Storage::disk('public')->delete('product/'. $product->image);
              $fileName = $slug . '.' . $image->getClientOriginalExtension();
              Storage::disk('public')->putFileAs('product', $image, $fileName);
              $product->image = $fileName;
              $product->save();
          }

          
          $variantsIds = collect($variants)->pluck('id')->toArray();
          
          $product ->variants()
          ->whereNotIn('id', $variantsIds)
          ->delete();
          //update variant
          foreach ($variants as $variant){
            if(!empty($variant['id'])){
              $product->variants()
              ->where('id', $variant['id'])
              ->update([
                'variant_name' => $variant['variant_name'],
                'price' => $variant['price'],
                'is_active' => $variant['is_active']
              ]);
            } else {
              $product->variants()->create([
                'variant_name' => $variant['variant_name'],
                'price' => $variant['price'],
                'is_active' => $variant['is_active']
              ]);
            }
          }
          toast()->success('Product Update Successfully');
          return redirect()->route('data-product.index', $id);
      }
      
   public function destroy($id) {
     $product = Product::findOrFail($id);
     Storage::disk('public')->delete('product/'. $product->image);
     $product->delete();
     toast()->success('Product Delete Successfully');
     return redirect()->route('data-product.index');
   }
}

