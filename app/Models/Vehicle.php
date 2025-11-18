<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'model', 
        'description',
        'daily_rate',
        'weekly_rate',
        'monthly_rate',
        'available'
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}