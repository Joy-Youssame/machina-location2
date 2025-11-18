@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Tableau de bord</h2>
        <p>Bienvenue, {{ Auth::user()->name }} !</p>
        
        <!-- Carte Actions rapides -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Actions rapides</h5>
                <a href="/vehicles" class="btn btn-primary">Voir les véhicules</a>
                <form action="/logout" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Déconnexion</button>
                </form>
            </div>
        </div>

        <!-- Carte Mes locations (SÉPARÉE) -->
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Mes locations</h5>
                <p>Consultez l'historique de vos locations</p>
                <a href="/my-rentals" class="btn btn-outline-primary">Voir mes locations</a>
            </div>
        </div>
    </div>
</div>
@endsection