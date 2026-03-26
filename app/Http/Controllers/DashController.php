<?php

namespace App\Http\Controllers;

use App\Models\chapitre;
use App\Models\cours;
use Illuminate\Http\Request;
use App\Models\User;

class DashController extends Controller
{
    public function getDash(){
        $cours = cours::count();
        $chapitre = chapitre::count();
        return view('dash-etudiant');
    }
}
