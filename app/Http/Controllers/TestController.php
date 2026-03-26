<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;
class TestController extends Controller
{
    public function getTest(){
        $test = Test::all();
        
        return view('liste-test',['data'=>$test]);
    }
    public function deleteTest($id){
      $test = Test::find($id);

      $test->delete();
      return redirect('/liste-test')->with('message','Test a étè suprime avec sucsée !');
    }
     public function addTest(Request $req){
        $test = new Test();

        $test->question = $req->question;
        $test->reponse = $req->reponse;
        $test->chapitre = $req->chapitre;

        $test->save();
        return redirect('/liste-test')->with('message','Test a étè ajouter avec sucsée !');
    }
}
