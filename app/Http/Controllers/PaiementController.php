<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
class PaiementController extends Controller
{
    public function getPaiement(){
        $paiement = Paiement::all();
        
        return view('liste-paiement',['data'=>$paiement]);
    }
    public function deletePaiement($id){
      $paiement = Paiement::find($id);

      $paiement->delete();
      return redirect('/liste-paiement')->with('message','paiement a étè suprime avec sucsée !');
    }
     public function addPaiement(Request $req){
      $paiement = new Paiement();
      
      $paiement->name = $req->name;
      $paiement->prix = $req->prix;
      $paiement->cuncard = $req->cuncard;
      $paiement->date = $req->date;
      
      
    
      
      $paiement->save();
      return redirect('/liste-paiement')->with('message','paiement a étè ajouter avec sucsée !');
    }
}
