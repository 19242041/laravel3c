<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{

    public function index() : View
    {
        //Ini coding untuk get atau ambil data dari model deskripsi
        $products = Product::latest()->paginate(10);

        //Ini coding akses ke view bersama dengan data
        return view('tampilan.index', compact('products'));
    }

public function create() : View
    {
        return view('tampilan.tambahproduk');
    }

    public function store(Request $request): RedirectResponse
    {
    //ini coding untuk membuat validasi
      $request->validate([ //ini menjalankan fungsi validasi
        'txtnama' => 'required',
        'txtdeskripsi' => 'required|min:5',
        'txtharga' => 'required|numeric',
        'txtstok' => 'required|numeric'
      ]);

      //ini coding oper data ke model lalu di simpan ke database
      Product::create([ //panggil model product lalu suruh model product menjalankan query simpan
        'title' => $request->txtnama, //format untuk simpan (panggil)
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
      ]);

      return redirect()->route('products.index');

    }

    public function edit(string $id): View
    {
     //ini coding menuju ke model untuk ambil data berdasarkan id (primary key)
     $products = Product::FindOrFail($id);

     //ini coding menuju ke view bersama data yang sudah dapat berdasarkan id 
      return view('tampilan.editproduk', compact('products'));
    }
    
      public function update(Request $request, $id): RedirectResponse
      {
    //ini coding untuk membuat validasi
      $request->validate([ //ini menjalankan fungsi validasi
        'txtnama' => 'required', //format untuk validasi dari masing-masing textfield
        'txtdeskripsi' => 'required|min:5',
        'txtharga' => 'required|numeric',
        'txtstok' => 'required|numeric'
      ]);

       //cari data dulu mana yang mau di update berdasarkan (id)
     $products = Product::FindOrFail($id);


     $products->update([
        'title' => $request->txtnama, //format untuk simpan (panggil field yang ada didatabase kemudian tempat asal data)
        'description' => $request->txtdeskripsi,
        'price' => $request->txtharga,
        'stock' => $request->txtstok
      ]);

      return redirect()->route('products.index');
    }

    public function destroy(string $id): RedirectResponse
    {
     $products = Product::FindOrFail($id);

     $products->delete();

     return redirect()->route('products.index');
    }

  }