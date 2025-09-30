<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function home(){
        $produits = Product::all();
        $categories = Category::all();
        return view('guest.home')->with('produits',$produits)->with('categories',$categories);
    }

    public function shoppage(){
        $products = Product::paginate(9);
        $categories = Category::all();
        return view('guest.shop')->with('products',$products)->with('categories',$categories);
    }

    public function about(){
        $products = Product::all();
        $categories = Category::all();
        return view('guest.about')->with('products',$products)->with('categories',$categories);
    }

    
    public function productDetails($id){
        $product=Product::find($id);
        $categories = Category::all();
        return view('guest.product-details')->with('categories',$categories)->with('product',$product);
    }

    public function shop($idcategory){
        $category = Category::find($idcategory);
        $products = $category->products()->paginate(9);
        $categories = Category::all();
        return view('guest.shop')->with('categories',$categories)->with('products',$products);
    }

    public function filtre(Request $request)
    {
        $categories = Category::all();
        $query = Product::query();

        // Filtrer par prix
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        // Filtrer par sexe
        if ($request->filled('sexe')) {
            $query->where('sexe', $request->sexe);
        }

        // Récupérer les produits filtrés
        $products = $query->paginate(9)->appends($request->all());

        return view('guest.shop', compact('products', 'categories'));
    }


    public function search(Request $request){
        $categories = Category::all();
        $products = Product::where('name','LIKE','%'.$request->keywords.'%')->paginate(9);
        return view('guest.shop')->with('categories',$categories)->with('products',$products);
    }
}
