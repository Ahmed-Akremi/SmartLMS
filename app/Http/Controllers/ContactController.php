<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
class ContactController extends Controller
{
     public function getContact(){
        $contact = Contact::all();
        
        return view('liste-contact',['data'=>$contact]);
    }
    public function getContactId($id){
        $contact = Contact::find($id);
          
        $contact->lire = 1;
        $contact->save();

        return view('afficher-contact',['data'=>$contact]);
    }
    public function updateContact(Request $request){
        $contact = Contact::find($request->id);
        $contact->nom = $request->nom;
        $contact->prenom = $request->prenom;
        $contact->email = $request->email;
    }
     public function addcontact(Request $req){
        $contact = new contact();

        $contact->name = $req->name;
        $contact->email = $req->email;
        $contact->sujet = $req->sujet;
        $contact->message = $req->message;

        $contact->save();
        return redirect('/ajouter-contact')->with('message','message a étè envoyer avec sucsée !');
    }
    public function deleteContact($id){
      $contact = Contact::find($id);

      $contact->delete();
      return redirect('/liste-contact')->with('message','Contact a étè suprime avec sucsée !');
    }
}
