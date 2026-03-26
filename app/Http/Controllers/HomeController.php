<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('liste-admin');
                case 'etudiant':
                    return redirect()->route('front.dash-etudiant');
                case 'formateur':
                    return redirect()->route('front.indexe');
                default:
                    return redirect()->route('home');
            }
        }

        return redirect('/');
        //return view('home');
        //return redirect('/liste-admin');
    }
}
