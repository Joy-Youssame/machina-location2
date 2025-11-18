<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration');
            $table->decimal('total_price', 10, 2);
            $table->boolean('child_seat')->default(false);
            $table->boolean('insurance')->default(false);
            $table->boolean('pro_contract')->default(false);
            $table->integer('start_km')->nullable();
            $table->integer('end_km')->nullable();
            $table->text('start_inspection')->nullable();
            $table->text('end_inspection')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rentals');
    }
};