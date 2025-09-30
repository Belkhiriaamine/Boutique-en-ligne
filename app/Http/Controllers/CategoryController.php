<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller{

    //fonction qui permet d'afficher la liste des categ
    public function index(){
        $categories= Category::all();
        return view('admin.categories.index')->with('categories',$categories);
    }

    //fonction qui permet d'ajouter une categ
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
        ]);

        $category= new Category();
        $category->name =$request->name;
        if ($category->save()){
            return redirect()->back();
        }else{
            echo "error";
        }
    }

    //fonction qui permet de supprimer une categ
    public function destroy($id){
        $categorie = Category::find($id);
        if ($categorie->delete()){
            return redirect()->back();
        }else{
            echo "error";
        }
    }

    //fonction qui permet de modifier une categ
    public function update(Request $request){
        $request->validate([
            'name'=>'required',
        ]);
        $id=$request->id_category;
        $categorie= Category::find($id);

        $categorie->name =$request->name;

        if ($categorie->update()){
            return redirect()->back();
        }else{
            echo "error";
        }
    }
}
