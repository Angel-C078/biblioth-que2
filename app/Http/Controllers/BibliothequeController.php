<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    //Afficher la liste des livres dans la bibliothèque

    public function index() {
        return view('accueil');
    }
}
