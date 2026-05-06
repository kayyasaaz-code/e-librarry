<?php

namespace App\Http\Controllers;

use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    // menampilkan data
    public function index() {
        $categories = Categories::all();
        return view('admin.category.index', compact('categories'));        
    }

    // menambahkan data kategori
    public function store(Request $request) {
        // dd($request->all());
        // validasi apakah datanya benar dan sesuai dengan yang diharapkan

        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // proses menyimpan data ke database

        Categories::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return "berhasil";
    }

    // update data
    public function update(Request $request,$id){
           // validasi apakah datanya benar dan sesuai dengan yang diharapkan

        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // pengecekan id,apakah datanya ada atu tida
        $categori = Categories::findOrFail($id);

        // perubahan dalam database

        $categori ->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil diupdate');

    }

    // hapus cateory
    public function destroy($id) {
        // cek data
        $category = Categories::findOrFail($id);
        // menghapus data
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus');
        
    }
}