<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    public function run()
    {
        Vehicle::create([
            'type' => 'berline',
            'model' => 'Peugeot 308',
            'description' => 'Berline compacte économique et confortable',
            'daily_rate' => 45,
            'weekly_rate' => 280,
            'monthly_rate' => 1000,
            'available' => true
        ]);

        Vehicle::create([
            'type' => 'suv',
            'model' => 'Renault Kadjar',
            'description' => 'SUV familial spacieux',
            'daily_rate' => 60,
            'weekly_rate' => 350,
            'monthly_rate' => 1200,
            'available' => true
        ]);

        Vehicle::create([
            'type' => 'moto',
            'model' => 'Yamaha MT-07',
            'description' => 'Moto roadster agile',
            'daily_rate' => 35,
            'weekly_rate' => 200,
            'monthly_rate' => 700,
            'available' => true
        ]);

        Vehicle::create([
            'type' => 'scooter',
            'model' => 'Piaggio Liberty',
            'description' => 'Scooter 125cc économique',
            'daily_rate' => 20,
            'weekly_rate' => 110,
            'monthly_rate' => 400,
            'available' => true
        ]);

        Vehicle::create([
            'type' => 'camionnette',
            'model' => 'Renault Trafic',
            'description' => 'Camionnette utilitaire 9m³',
            'daily_rate' => 70,
            'weekly_rate' => 400,
            'monthly_rate' => 1500,
            'available' => true
        ]);
    }
}