<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    //Afficher la liste des livres dans la bibliothèque

    public function index() {
        //Récupération des 5 derniers livres avec pagination

        $books=Book::paginate(10);
        //dd($books);
        return view('accueil', compact('books'));
        
    }
}
