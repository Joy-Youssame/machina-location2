<?php
namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('available', true)->get();
        return view('vehicles.index', compact('vehicles'));
    }
    
    public function calculatePrice(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'duration' => 'required|integer|min:1'
        ]);
        
        $vehicle = Vehicle::find($request->vehicle_id);
        $days = $request->duration;
        
        if ($days >= 30) {
            $price = $vehicle->monthly_rate * ceil($days / 30);
        } elseif ($days >= 7) {
            $price = $vehicle->weekly_rate * ceil($days / 7);
        } else {
            $price = $vehicle->daily_rate * $days;
        }
        
        if ($request->has('child_seat')) {
            $price += 5 * $days;
        }
        if ($request->has('insurance')) {
            $price += 15 * $days;
        }
        
        return response()->json(['price' => $price]);
    }
}
