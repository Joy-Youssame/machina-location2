@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Mes locations</h2>
        
        @if($rentals->isEmpty())
            <div class="alert alert-info">
                Vous n'avez aucune location pour le moment.
                <a href="/vehicles" class="alert-link">Louer un véhicule</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Véhicule</th>
                            <th>Période</th>
                            <th>Durée</th>
                            <th>Options</th>
                            <th>Prix total</th>
                            <th>Statut</th>
                            <th>Date réservation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentals as $rental)
                        <tr>
                            <td>
                                <strong>{{ $rental->vehicle->model }}</strong><br>
                                <small class="text-muted">
                                    @switch($rental->vehicle->type)
                                        @case('berline') 🏎️ Berline @break
                                        @case('suv') 🚙 SUV @break
                                        @case('moto') 🏍️ Moto @break
                                        @case('scooter') 🛵 Scooter @break
                                        @case('camionnette') 🚐 Camionnette @break
                                        @case('camion') 🚛 Camion @break
                                    @endswitch
                                </small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}<br>
                                au<br>
                                {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                            </td>
                            <td>{{ $rental->duration }} jours</td>
                            <td>
                                @if($rental->child_seat)
                                    <span class="badge bg-info">Siège enfant</span><br>
                                @endif
                                @if($rental->insurance)
                                    <span class="badge bg-success">Assurance</span><br>
                                @endif
                                @if($rental->pro_contract)
                                    <span class="badge bg-warning">Contrat pro</span>
                                @endif
                            </td>
                            <td><strong>{{ $rental->total_price }}€</strong></td>
                            <td>
                                <span class="badge bg-{{ $rental->status == 'confirmed' ? 'success' : 'secondary' }}">
                                    {{ $rental->status }}
                                </span>
                            </td>
                            <td>{{ $rental->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        
        <div class="mt-3">
            <a href="/vehicles" class="btn btn-primary">Louer un autre véhicule</a>
            <a href="/dashboard" class="btn btn-outline-secondary">Retour au tableau de bord</a>
        </div>
    </div>
</div>
@endsection