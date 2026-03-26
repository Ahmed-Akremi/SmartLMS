<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
class CategorieController extends Controller
{
    public function getCategorie(){
        $categorie = Categorie::all();
        
        return view('liste-categorie',['data'=>$categorie]);
    }

    
    public function getCategorieId($id){
        $categorie = Categorie::find($id);

        return view('modifier-categorie',['data'=>$categorie]);
    }



    public function deleteCategorie($id){
      $categorie = Categorie::find($id);

      $categorie->delete();
      return redirect('/liste-categorie')->with('message','Categorie a étè suprime avec sucsée !');
    }



    public function addCategorie(Request $req){
      $categorie = new Categorie();
      
      $categorie->name = $req->name;
      $categorie->image = $req->image;
      
      $categorie->save();
      return redirect('/liste-categorie')->with('message','Categorie a étè ajouter avec sucsée !');
    }



  public function updateCategorie(Request $req){
      //$categorie = new Categorie();
      $categorie = Categorie::find($req->id);

      $categorie->name = $req->name;
      $categorie->image = $req->image;
      
      $categorie->save();
      return redirect('/liste-categorie')->with('message','Categorie a étè ajouter avec sucsée !');
    }

  
}

