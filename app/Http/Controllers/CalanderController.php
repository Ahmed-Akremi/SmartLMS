<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calander;
class CalanderController extends Controller
{
     public function getCalander(){
        $calander = Calander::all();
        
        return view('liste-calander',['data'=>$calander]);
    }
    public function deleteCalander($id){
      $calander = Calander::find($id);

      $calander->delete();
      return redirect('/liste-calander')->with('message','Calander a étè suprime avec sucsée !');
    }

    public function getCalanderId($id){
        $calander = Calander::find($id);

        return view('modifier-calander',['data'=>$calander]);
    }
    public function addCalander(Request $req){
      $calander = new Calander();
      
      $calander->titre = $req->titre;
      $calander->formateur = $req->formateur;
      $calander->nombre_place = $req->nombre_place;
      $calander->idetudiant = $req->idetudiant;
      $calander->save();
      return redirect('/liste-calander')->with('message','Calander a étè ajouter avec sucsée !');
    }



    public function updateCalander(Request $req){
      //$calander = new Calander();
      $calander = Calander::find($req->id);

      $calander->titre = $req->titre;
      $calander->formateur = $req->formateur;
      $calander->nombre_place = $req->nombre_place;
      $calander->idetudiant = $req->idetudiant;
      $calander->save();
      return redirect('/liste-calander')->with('message','Calander a étè modifier avec sucsée !');
    }
      
    
}
