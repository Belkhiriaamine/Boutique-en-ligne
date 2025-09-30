<?php

namespace App\Http\Controllers;

use App\Product;
use App\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //fonction qui permet d'afficher la liste des produits
    public function index(){
        $products= Product::all();
        $categories= Category::all();
        return view('admin.products.index')->with('products',$products)->with('categories',$categories);
    }

    //fonction qui permet d'ajouter un produit
    public function store(Request $request){
        $produit= new Product();
        $produit->category_id=$request->categorie;
        $produit->name=$request->name;
        $produit->sexe=$request->sexe;
        $produit->description=$request->description;
        $produit->price=$request->price;
        // Image
        $newname=uniqid();
        $image= $request->file('photo');
        $newname .= "." . $image->getClientOriginalExtension();
        $destinationPath='uploads';
        $image->move($destinationPath, $newname);
        $produit->photo=$newname;

        if($produit->save()){
            return redirect()->back();
        }else{
            echo"erreur";
        }
    }

    //fonction qui permet de supprimer un produit
    public function destroy($id){
        $produit = Product::find($id);

        $file_path = public_path().'/uploads/'.$produit->photo;
        unlink($file_path);
        if ($produit->delete()){
            return redirect()->back();
        }else{
            echo "error";
        }
    }

    //fonction qui permet de modifier un produit
    public function update(Request $request){
        $produit= Product::find($request->idproduit);
        $produit->category_id=$request->categorie;
        $produit->name=$request->name;
        $produit->sexe=$request->sexe;
        $produit->description=$request->description;
        $produit->price=$request->price;

        //modifier photo
        if($request->file('photo')){
            $file_path= public_path().'/uploads/'.$produit->photo;
            unlink($file_path);
            $newname=uniqid();
            $image= $request->file('photo');
            $newname .= "." . $image->getClientOriginalExtension();
            $destinationPath='uploads';
            $image->move($destinationPath, $newname);
            $produit->photo=$newname;
        }
        
        if($produit->update()){
            return redirect()->back();
        }else{
           echo"erreur";
        }
    }
}
