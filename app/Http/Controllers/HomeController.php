<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil professionnelle
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Affiche la page de démo
     */
    public function demo()
    {
        return view('demo');
    }
}
