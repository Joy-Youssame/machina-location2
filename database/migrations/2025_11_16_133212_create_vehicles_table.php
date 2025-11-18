<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['berline', 'suv', 'moto', 'scooter', 'camionnette', 'camion']);
            $table->string('model');
            $table->text('description')->nullable();
            $table->decimal('daily_rate', 8, 2);
            $table->decimal('weekly_rate', 8, 2);
            $table->decimal('monthly_rate', 8, 2);
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
};
