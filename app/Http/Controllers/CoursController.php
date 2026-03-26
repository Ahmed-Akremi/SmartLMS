<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\chapitre;
class CoursController extends Controller
{
   public function getCourse(){
        $cours = Cours::all();
        
        return view('front.dash-etudiant', ['data' => $cours]);
    }
     public function getCours(){
        $cours = Cours::all();
        
        return view('liste-cours',['data'=>$cours]);
    }
    public function deleteCours($id){
      $cours = Cours::find($id);

      $cours->delete();
      return redirect('/liste-cours')->with('message','Cours a étè suprime avec sucsée !');
    }
     public function getCoursId($id){
        $cours = Cours::find($id);

        return view('modifier-cours',['data'=>$cours]);
    }
    public function getDetailId($id){
        $cours = Cours::find($id);

        return view('front.detail',['data'=>$cours]);
    }
    public function addCours(Request $req){
      $cours = new Cours();
      
      $cours->name = $req->name;
      $cours->description = $req->description;
      $cours->prix = $req->prix;
      $cours->categorie = $req->categorie;
      $cours->formateur = $req->formateur;
      $cours->image = $req->image;
      $cours->duree = $req->duree;
    
      
      $cours->save();
      return redirect('/liste-cours')->with('message','Cours a étè ajouter avec sucsée !');
    }
    public function addCourses(Request $req){
      $cours = new Cours();
      
      $cours->name = $req->name;
      $cours->description = $req->description;
      $cours->prix = $req->prix;
      $cours->categorie = $req->categorie;
      $cours->formateur = $req->formateur;
      $cours->image = $req->image;
      $cours->duree = $req->duree;
    
      
      $cours->save();
      return redirect('/courses')->with('message','Cours a étè ajouter avec sucsée !');
    }
    public function updateCours(Request $req){
      //$categorie = new Categorie();
      $cours = Cours::find($req->id);

      $cours->name = $req->name;
      $cours->description = $req->description;
      $cours->prix = $req->prix;
      $cours->categorie = $req->categorie;
      $cours->formateur = $req->formateur;
      $cours->image = $req->image;
      $cours->duree = $req->duree;
    
      
      $cours->save();
      return redirect('/liste-cours')->with('message','Cours a étè modifier avec sucsée !');
    }
   
}
