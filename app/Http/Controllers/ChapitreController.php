<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chapitre;
use Illuminate\Support\Facades\DB;
class ChapitreController extends Controller
{
     public function getChapitre(){
        $chapitre = Chapitre::all();
        
        return view('liste-chapitre',['data'=>$chapitre]);
    }
    public function getChap(){
        $chapitre = Chapitre::all();
        
        return view('front.chapitre',['data'=>$chapitre]);
    }
    public function deleteChapitre($id){
      $chapitre = Chapitre::find($id);

      $chapitre->delete();
      return redirect('/liste-chapitre')->with('message','Chapitre a étè suprime avec sucsée !');
    }
    public function getChapitreId($id){
        $chapitre = Chapitre::find($id);

        return view('modifier-chapitre',['data'=>$chapitre]);
    }
    public function addChapitre(Request $req){
      $chapitre = new Chapitre();
      
      $chapitre->titre = $req->titre;
      $chapitre->description = $req->description;
      $chapitre->video = $req->video;
      $chapitre->cour = $req->cour;
      $chapitre->duree = $req->duree;
    
      
      $chapitre->save();
      return redirect('/liste-chapitre')->with('message','Chapitre a étè ajouter avec sucsée !');
    }
    public function updateChapitre(Request $req){
      //$chapitre = new Chapitre();
      $chapitre = Chapitre::find($req->id);

      $chapitre->titre = $req->titre;
      $chapitre->description = $req->description;
      $chapitre->video = $req->video;
      $chapitre->cour = $req->cour;
      $chapitre->duree = $req->duree;
    
      
      $chapitre->save();
      return redirect('/liste-chapitre')->with('message','Chapitre a étè modifier avec sucsée !');
    }
   
}
