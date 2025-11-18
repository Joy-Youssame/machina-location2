@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1>Bienvenue chez Machina Location</h1>
    <p class="lead">Louez le véhicule de votre choix en quelques clics</p>
    
    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">🏎️ Berline</h5>
                    <p class="card-text">Confort et élégance pour vos déplacements</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">🚙 SUV</h5>
                    <p class="card-text">Espace et praticité pour la famille</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">🏍️ Moto</h5>
                    <p class="card-text">Liberté et sensations fortes</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        @auth
            <a href="/vehicles" class="btn btn-primary btn-lg">Voir nos véhicules</a>
        @else
            <a href="/register" class="btn btn-primary btn-lg">Créer un compte</a>
            <a href="/login" class="btn btn-outline-primary btn-lg">Se connecter</a>
        @endauth
    </div>
</div>
@endsection