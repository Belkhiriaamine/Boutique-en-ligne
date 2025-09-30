<?php

namespace App\Http\Controllers;

use App\Review;
use App\Product;
use App\Category;
use App\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function dashboard(){
        $produits = Product::all();
        $categories = Category::all();
        return view('guest.home')->with('produits',$produits)->with('categories',$categories);
    }

    public function profile(){
        $produits = Product::all();
        $categories = Category::all();
        return view('guest.profile')->with('produits',$produits)->with('categories',$categories);
    }

    public function updateProfile(Request $request){
        Auth::user()->name=$request->name;
        Auth::user()->email=$request->email;
        if($request->password){
            Auth::user()->password=Hash::make($request->password);
        }
        Auth::user()->update();
        return redirect('/client/profile')->with('success','Client Modifier avec success .. !');
    }

    public function addReview(Request $request){
        $review = new Review();
        $review->rate=$request->rate;
        $review->product_id=$request->product_id;
        $review->content=$request->content;
        $review->user_id=Auth::user()->id;

        $review->save();

        return redirect()->back();
    }

    public function cart(){
        $categories = Category::all();
        $commande = Commande::where('client_id', Auth::user()->id)->where('etat', 'en cours')->first();
    
        // If no 'commande' is found, redirect to a different page with an error message
        if (!$commande) {
            return redirect('/client/dashboard')->with('error', 'Votre panier est vide ou n\'existe pas.');
        }
    
        $commande->load('lignecommandes.product');
        
        // Pass the data to the view
        return view('guest.cart', compact('categories', 'commande'));
    }
    

    public function chekoutpage(Request $request){
        $commande=Commande::find($request->commande);
        $categories =Category::all();
        return view('guest.chekout')->with('categories', $categories)->with('commande',$commande);
    }

    public function chekout(Request $request){
        $produits = Product::all();
        $categories = Category::all();
        $commande = Commande::find($request->commande);
        $commande->etat ="payee";
        $commande->prenom = $request->prenom;
        $commande->nom = $request->nom;
        $commande->email = $request->email;
        $commande->num_tel = $request->num_tel;
        $commande->adresse = $request->adresse;
        $commande->update();
        return redirect('/')->with('produits',$produits)->with('categories',$categories);
    }

    public function afficherMessage(){
        $produits = Product::all();
        $categories = Category::all();
        return view('guest.bloquer')->with('produits',$produits)->with('categories',$categories);
    }
}
