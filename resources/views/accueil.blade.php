@extends('layouts.bibliotheque')

@section('content')
    <!-- CATALOGUE -->
        <section class="card">
            <div class="card-header">
                <h2>Tous les livres</h2>
                <div class="badge-count">42 ouvrages</div>
            </div>
            <x-category/>
             <div class="catalog-list">
                <!--Affichage de la liste des livres disponibles-->
                <x-book-item/>

             </div>
        </section>
@endsection
