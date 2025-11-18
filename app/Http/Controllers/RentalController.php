<?php
namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'child_seat' => 'boolean',
            'insurance' => 'boolean',
            'pro_contract' => 'boolean'
        ]);

        $vehicle = Vehicle::find($request->vehicle_id);
        $startDate = new \DateTime($request->start_date);
        $endDate = new \DateTime($request->end_date);
        $duration = $startDate->diff($endDate)->days;

        // Calcul du prix
        if ($duration >= 30) {
            $basePrice = $vehicle->monthly_rate * ceil($duration / 30);
        } elseif ($duration >= 7) {
            $basePrice = $vehicle->weekly_rate * ceil($duration / 7);
        } else {
            $basePrice = $vehicle->daily_rate * $duration;
        }

        $optionsPrice = 0;
        if ($request->child_seat) {
            $optionsPrice += 5 * $duration;
        }
        if ($request->insurance) {
            $optionsPrice += 15 * $duration;
        }

        $totalPrice = $basePrice + $optionsPrice;

        // Création de la location
        $rental = Rental::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $request->vehicle_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'duration' => $duration,
            'total_price' => $totalPrice,
            'child_seat' => $request->child_seat ?? false,
            'insurance' => $request->insurance ?? false,
            'pro_contract' => $request->pro_contract ?? false,
            'status' => 'confirmed'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location confirmée avec succès !',
            'rental_id' => $rental->id
        ]);
    }

    public function index()
    {
        $rentals = Rental::where('user_id', Auth::id())
                        ->with('vehicle')
                        ->orderBy('created_at', 'desc')
                        ->get();
        
        return view('rentals.index', compact('rentals'));
    }
}