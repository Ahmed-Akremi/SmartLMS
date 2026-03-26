<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certif;
class CertifController extends Controller
{
     public function getCertifs(){
        $certifs = Certif::all();
        
        return view('liste-certifs',['data'=>$certifs]);
    }
     
    public function deleteCertifs($id){
      $certifs = Certif::find($id);

      $certifs->delete();
      return redirect('/liste-certifs')->with('message','Certifs a étè suprime avec sucsée !');
    }
    public function addCertif(Request $req){
      $certif = new Certif();
      
      $certif->titre = $req->titre;
      $certif->name = $req->name;
      $certif->duree = $req->duree;
      $certif->formateur = $req->formateur;
      
      
    
      
      $certif->save();
      return redirect('/liste-certifs')->with('message','Certif a étè ajouter avec sucsée !');
    }
   
}

