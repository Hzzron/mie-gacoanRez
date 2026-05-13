<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // HOME
    public function home()
    {
        $menus = Menu::latest()->get();

        $categories = Menu::select('kategori')
                          ->distinct()
                          ->get();

        return view('home', compact('menus', 'categories'));
    }

    // DETAIL
    public function detail($id)
    {
        $menu = Menu::findOrFail($id);

        return view('detail', compact('menu'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('create');
    }

    // STORE MENU
    public function store(Request $request)
    {
        $gambar = time().'.'.$request->gambar->extension();

        $request->gambar->move(public_path('images'), $gambar);

        Menu::create([
            'nama'=>$request->nama,
            'harga'=>$request->harga,
            'deskripsi'=>$request->deskripsi,
            'kategori'=>$request->kategori,
            'gambar'=>$gambar,
        ]);

        return redirect('/');
    }

    // CATEGORY
    public function category($kategori)
    {
        $menus = Menu::where('kategori', $kategori)->get();

        $categories = Menu::select('kategori')
                          ->distinct()
                          ->get();

        return view('home', compact('menus', 'categories'));
    }

    // SEARCH
    public function search(Request $request)
    {
        $keyword = $request->search;

        $menus = Menu::where('nama', 'LIKE', '%'.$keyword.'%')->get();

        $categories = Menu::select('kategori')
                          ->distinct()
                          ->get();

        return view('home', compact('menus', 'categories'));
    }

    // FAVORITE
    public function favorite($id)
    {
        $menu = Menu::findOrFail($id);

        $menu->favorite = !$menu->favorite;

        $menu->save();

        return back();
    }

    // CART PAGE
    public function showCart()
    {
        $cart = session()->get('cart', []);

        return view('cart', compact('cart'));
    }

    // ADD TO CART
    public function addToCart($id)
    {
        $menu = Menu::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id]))
        {
            $cart[$id]['qty']++;
        }
        else
        {
            $cart[$id] = [
                "nama" => $menu->nama,
                "harga" => $menu->harga,
                "gambar" => $menu->gambar,
                "qty" => 1
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Menu masuk keranjang');
    }

    // REMOVE CART
    public function removeCart($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id]))
        {
            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        return back();
    }

    // CHECKOUT PAGE
    public function checkout()
    {
        $cart = session()->get('cart', []);

        return view('checkout', compact('cart'));
    }

    // PROCESS CHECKOUT
    public function processCheckout(Request $request)
    {
        session()->forget('cart');

        return redirect('/success');
    }

    // SUCCESS PAGE
    public function success()
    {
        return view('success');
    }
}