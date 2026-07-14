<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryStoreRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index (){
        confirmDelete('Data will be Deleted Permanently');
        $categories = Category :: Select('id','category_name','slug','image')->get()->map(function($q){
            $q->image = asset('storage/category/' . $q->image);
            return $q;
        });
        return view('category.index',compact('categories'));
    }

    public function Create()
    {
        return view ('category.create');
    }

    public function store(CategoryStoreRequest $request) {
        $slug = Str::slug($request->category_name);
        $image = $request->file('image');
        $fileName = $slug . '.' . $image->getClientOriginalExtension();

        Storage::disk('public')->putFileAs('category', $image, $fileName);
        Category::create([
            'category_name' => $request->category_name,
            'slug'          => $slug,
            'image'         => $fileName,
        ]);

        toast()->success('Category Created succesfully');
        return redirect()->route('data-category.index');
    }
    public function edit($slug){
        $category  = Category::where ('slug', $slug)->first();
        $category->image = asset('storage/category/' . $category->image);
        return view('category.edit', compact('category'));
    }

    public function destroy($slug){
        $category  = Category::where ('slug', $slug)->first();
        Storage::disk('public')->delete('category/' . $category->image);
        $category->delete();
        toast()->success('Category Deleted succesfully');
        return redirect()->route('data-category.index');
    }

   
    public function update(Request $request, $slug)
    {
    // 1. Cari data kategori lama berdasarkan slug
    $category = Category::where('slug', $slug)->firstOrFail();

    // 2. Siapkan data yang akan diupdate
    $slugBaru = Str::slug($request->category_name);
    $dataUpdate = [
        'category_name' => $request->category_name,
        'slug' => $slugBaru,
    ];

    // 3. Cek apakah ada file gambar baru yang diupload
    if ($request->hasFile('image')) {
        // Hapus gambar lama dari storage jika ada
        if ($category->image) {
            Storage::disk('public')->delete('category/' . $category->image);
        }

        // Upload gambar baru
        $image = $request->file('image');
        $fileName = $slugBaru . '.' . $image->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('category', $image, $fileName);
        
        // Masukkan nama file baru ke data update
        $dataUpdate['image'] = $fileName;
    }

    // 4. Update data ke database
    $category->update($dataUpdate);

    // 5. Tampilkan toast sukses dan redirect
    toast()->success('Category Updated successfully');
    return redirect()->route('data-category.index'); // Sesuaikan nama route index kamu, jika 'data-category.index' ubah saja
    }

    public function show($slug){
        $category  = Category::where ('slug', $slug)->first();
        $category->image = asset('storage/category/' . $category->image);
        return view('category.show', compact('category'));
       
    }

    
}
