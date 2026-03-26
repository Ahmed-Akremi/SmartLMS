<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class FormateurController extends Controller
{
    public function getFormateur(){
        $formateur = User::all()->where('role','formateur');
        
        return view('liste-formateur',['data'=>$formateur]);
    }
    public function deleteFormateur($id){
      $formateur = User::find($id);

      $formateur->delete();
      return redirect('/liste-formateur')->with('message','Formateur a étè suprime avec sucsée !');
    }
    public function getFormateurId($id){
        $formateur = User::find($id);

        return view('modifier-formateur',['data'=>$formateur]);
    }
     public function addFormateur(Request $req){
        $formateur = new User();

        $formateur->name = $req->name;
        $formateur->email = $req->email;
        $formateur->password = $req->password;
        $formateur->role = "formateur";
        $formateur->save();
        return redirect('/liste-formateur')->with('message','Formateur a étè ajouter avec sucsée !');
    }
    public function updateFormateur(Request $req){
        //$formateur = new Formateur();
        $formateur = User::find($req->id);

        $formateur->name = $req->name;
        $formateur->email = $req->email;
        $formateur->password = $req->password;

        $formateur->save();
        return redirect('/liste-formateur')->with('message','Formateur a étè modifier avec sucsée !');
    }
    public function getIndexe()
    {
        return view('front.indexe');
    }
}
