<?php

namespace App\Http\Controllers;

use App\Commande;
use App\LigneCommande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    public function store(Request $request){
        $commande = Commande::where('client_id', Auth::user()->id)
            ->where('etat', 'en cours')
            ->first();

        if ($commande) {
            // Vérifier si le produit est déjà dans le panier
            $existe=false;
            foreach($commande->lignecommandes as $lignec){
                if ($lignec->product_id == $request->idproduct) {
                    $existe=true;
                    return redirect('client/cart')->with('error', 'Ce produit est déjà dans votre panier.');
                }
            }

            if (!$existe){
                // Ajouter une nouvelle ligne de commande
                $lc = new LigneCommande();
                $lc->product_id = $request->idproduct;
                $lc->commande_id = $commande->id;
                $lc->save();
            }
            return redirect('client/cart')->with('success', 'Produit ajouté au panier.');
        } else {
            // Création d'une nouvelle commande
            $commande = new Commande();
            $commande->client_id = Auth::user()->id;

            if ($commande->save()) {
                // Ajouter une nouvelle ligne de commande
                $lc = new LigneCommande();
                $lc->product_id = $request->idproduct;
                $lc->commande_id = $commande->id;
                $lc->save();

                return redirect('client/cart')->with('success', 'Produit ajouté au panier.');
            } else {
                return redirect()->back()->with('error', 'Impossible de commander le produit.');
            }
        }
    }

    public function ligneCommandeDestroy($idlc){
        $lc=LigneCommande::find($idlc);
        $lc->delete();
        return redirect('client/cart')->with('success', 'Produit Suprimer');
    }

    public function validerCommande($id) {
        $commande = Commande::find($id);
        if ($commande) {
            // Supprimer les produits associés à la commande
            foreach($commande->lignecommandes as $ligne) {
                $produit = $ligne->product;
                if($produit) {
                    $produit->delete();
                }
            }
            
            // Supprimer les lignes de commande
            $commande->lignecommandes()->delete();
            
            // Supprimer la commande elle-même
            $commande->delete();
            
            return redirect()->back()->with('success', 'Commande validée et supprimée avec succès');
        }
        return redirect()->back()->with('error', 'Commande introuvable');
    }

}
