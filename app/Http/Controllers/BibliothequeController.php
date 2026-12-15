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

    //Méthode pour enregistrer la réservation en base de donnée a partir de l'id ($book) du livre

    public function reservation(Book $book) {

    /*Enrgistrement de la réservation des donnnées de l'id 
    en fonction l'utilisateur connecté de borrow date et de return date.
    */

    $user = auth()->user();

    $borrow = $user->borrows()->create([
        'borrow_date' => now(),
        'return_date' => now()->addDays(14),
        'book_id' => $book->id,
    ]);
    }

     //lister tous les emprunts
     public function bookborrow() {
            //Récupération de la liste des livres empruntés   
               $books = Book::paginate(10);             
            return view('bookborrow', compact('books'));


         }
}



 

    
    
   