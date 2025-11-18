@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2>Nos véhicules disponibles</h2>
        <p>Choisissez le véhicule qui correspond à vos besoins</p>
    </div>
</div>

<div class="row">
    @foreach($vehicles as $vehicle)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $vehicle->model }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">
                    @switch($vehicle->type)
                        @case('berline') 🏎️ Berline @break
                        @case('suv') 🚙 SUV @break
                        @case('moto') 🏍️ Moto @break
                        @case('scooter') 🛵 Scooter @break
                        @case('camionnette') 🚐 Camionnette @break
                        @case('camion') 🚛 Camion @break
                    @endswitch
                </h6>
                
                @if($vehicle->description)
                    <p class="card-text">{{ $vehicle->description }}</p>
                @endif
                
                <div class="mt-3">
                    <strong>Tarifs :</strong>
                    <ul class="list-unstyled">
                        <li>Jour : {{ $vehicle->daily_rate }}€</li>
                        <li>Semaine : {{ $vehicle->weekly_rate }}€</li>
                        <li>Mois : {{ $vehicle->monthly_rate }}€</li>
                    </ul>
                </div>
                
                <button class="btn btn-primary w-100" data-bs-toggle="modal" 
                        data-bs-target="#rentalModal" data-vehicle-id="{{ $vehicle->id }}"
                        data-vehicle-model="{{ $vehicle->model }}">
                    Louer ce véhicule
                </button>
            </div>
        </div>
    </div>
    @endforeach
    
    @if($vehicles->isEmpty())
    <div class="col-md-12">
        <div class="alert alert-info">
            Aucun véhicule disponible pour le moment.
        </div>
    </div>
    @endif
</div>

<!-- Modal de location -->
<div class="modal fade" id="rentalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Louer un véhicule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rentalForm">
                    @csrf
                    <input type="hidden" id="vehicle_id" name="vehicle_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Véhicule</label>
                        <input type="text" class="form-control" id="vehicle_model" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Date de début</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Date de fin</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Durée : <span id="duration">0</span> jours</label>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="child_seat" name="child_seat">
                        <label class="form-check-label" for="child_seat">Siège enfant (+5€/jour)</label>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="insurance" name="insurance">
                        <label class="form-check-label" for="insurance">Assurance tous risques (+15€/jour)</label>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Prix total : <span id="total_price">0</span>€</strong>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="submitRental()">Confirmer la location</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentVehicleId = null;

// Initialiser le modal
document.getElementById('rentalModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    currentVehicleId = button.getAttribute('data-vehicle-id');
    document.getElementById('vehicle_id').value = currentVehicleId;
    document.getElementById('vehicle_model').value = button.getAttribute('data-vehicle-model');
    
    // Réinitialiser le formulaire
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('child_seat').checked = false;
    document.getElementById('insurance').checked = false;
    document.getElementById('duration').textContent = '0';
    document.getElementById('total_price').textContent = '0';
});

// Calculer la durée et le prix
function calculatePrice() {
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(document.getElementById('end_date').value);
    
    if (startDate && endDate && startDate < endDate) {
        const duration = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
        document.getElementById('duration').textContent = duration;
        
        // Appel AJAX pour calculer le prix
        fetch('/calculate-price', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                vehicle_id: currentVehicleId,
                duration: duration,
                child_seat: document.getElementById('child_seat').checked,
                insurance: document.getElementById('insurance').checked
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('total_price').textContent = data.price;
        })
        .catch(error => {
            console.error('Error calculating price:', error);
        });
    }
}

// Écouter les changements de dates et options
document.getElementById('start_date').addEventListener('change', calculatePrice);
document.getElementById('end_date').addEventListener('change', calculatePrice);
document.getElementById('child_seat').addEventListener('change', calculatePrice);
document.getElementById('insurance').addEventListener('change', calculatePrice);

function submitRental() {
    console.log('Début de la soumission...');
    
    // Validation
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (!startDate || !endDate) {
        alert('Veuillez sélectionner les dates de début et de fin');
        return;
    }
    
    if (new Date(startDate) >= new Date(endDate)) {
        alert('La date de fin doit être après la date de début');
        return;
    }

    const formData = new FormData();
    formData.append('vehicle_id', document.getElementById('vehicle_id').value);
    formData.append('start_date', startDate);
    formData.append('end_date', endDate);
    formData.append('child_seat', document.getElementById('child_seat').checked ? '1' : '0');
    formData.append('insurance', document.getElementById('insurance').checked ? '1' : '0');
    formData.append('pro_contract', '0');

    console.log('Envoi de la requête...');
    
    fetch('/rentals', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => {
        console.log('Statut de la réponse:', response.status);
        if (!response.ok) {
            throw new Error('Erreur réseau: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Réponse reçue:', data);
        if (data.success) {
            // Fermer le modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('rentalModal'));
            if (modal) modal.hide();
            
            alert(data.message);
            window.location.href = '/my-rentals';
        } else {
            alert('Erreur: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Erreur complète:', error);
        alert('Erreur lors de la réservation: ' + error.message);
    });
}
</script>
@endsection