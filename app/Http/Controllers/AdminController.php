<?php

namespace App\Http\Controllers;

use App\User;
use App\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function profile(){
        return view('admin.profile');
    }

    public function updateProfile(Request $request){
        Auth::user()->name=$request->name;
        Auth::user()->email=$request->email;
        if($request->password){
            Auth::user()->password=Hash::make($request->password);
        }
        Auth::user()->update();
        return redirect('/admin/profile')->with('success','Admin Modifier avec success .. !');
    }

    public function commandes(){
        $commande=Commande::all();
        return view('admin.commandes.index')->with('commande',$commande);
    }

    public function clients(){
        $clients= User::where('role','user')->get();
        return view('admin.clients.index')->with('clients',$clients);
    }

    public function bloque($iduser){
        $client= User::find($iduser);
        $client->is_active=false;
        $client->update();
        return redirect()->back()->with('success','Client Bloquer');
    }

    public function activer($iduser){
        $client= User::find($iduser);
        $client->is_active=true;
        $client->update();
        return redirect()->back()->with('success','Client Debloquer');
    }
}
