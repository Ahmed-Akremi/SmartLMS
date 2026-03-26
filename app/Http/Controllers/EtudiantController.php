<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class EtudiantController extends Controller
{
  public function getEtudiant(){
        $etudiant = User::all()->where('role','etudiant');
        
        return view('liste-etudiant',['data'=>$etudiant]);
    }
    public function deleteEtudiant($id){
      $etudiant = User::find($id);

      $etudiant->delete();
      return redirect('/liste-etudiant')->with('message','etudiant a étè suprime avec sucsée !');
    }
    public function getEtudiantId($id){
        $etudiant = User::find($id);

        return view('modifier-etudiant',['data'=>$etudiant]);
    }
    public function addEtudiant(Request $req){
        $etudiant = new User();

        $etudiant->name = $req->name;
        $etudiant->email = $req->email;
        $etudiant->password = $req->password;
        $etudiant->role = "etudiant";

        $etudiant->save();
        return redirect('/liste-etudiant')->with('message','etudiant a étè ajouter avec sucsée !');
    }
    public function updateEtudiant(Request $req){
        //$etudiant = new Etudiant();
        $etudiant = User::find($req->id);

        $etudiant->name = $req->name;
        $etudiant->email = $req->email;
        $etudiant->password = $req->password;

        $etudiant->save();
        return redirect('/liste-etudiant')->with('message','etudiant a étè modifier avec sucsée !');
    }
    public function getlisteCours()
    {
        return view('front.liste-cours');
    }

}
