<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Committee;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil professionnelle
     */
    public function index()
    {
        $stats = [
            'committees' => Committee::count(),
            'documents' => Document::count(),
            'meetings' => Meeting::count(),
            'active_users' => User::where('is_active', true)->count() ?: User::count(),
        ];

        return view('welcome', compact('stats'));
    }

    /**
     * Affiche la page de démo
     */
    public function demo()
    {
        return view('demo');
    }
}