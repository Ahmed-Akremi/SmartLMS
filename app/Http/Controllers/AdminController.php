<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class AdminController extends Controller
{
   public function getAdmin(){
        $admin = User::all()->where('role','admin');//select * from users where role = 'admin'
        
        return view('liste-admin',['data'=>$admin]);
    }
    public function deleteAdmin($id){
      $admin = User::find($id);

      $admin->delete();
      return redirect('/liste-admin')->with('message','admin a étè suprime avec sucsée !');
    }
    public function getAdminId($id){
        $admin = User::find($id);

        return view('modifier-admin',['data'=>$admin]);
    }
    public function addAdmin(Request $req){
        $admin = new User();

        $admin->name = $req->name;
        $admin->email = $req->email;
        $admin->password = $req->password;

        $admin->save();
        return redirect('/liste-admin')->with('message','admin a étè ajouter avec sucsée !');
    }
   
    public function updateAdmin(Request $req){
        //$admin = new Admin();
        $admin = User::find($req->id);

        $admin->name = $req->name;
        $admin->email = $req->email;
        $admin->password = $req->password;

        $admin->save();
        return redirect('/liste-admin')->with('message','admin a étè modifier avec sucsée !');
    }
}

