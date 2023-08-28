<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //esta tabela corresponde à dos portáteis
        Schema::create('laptops', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('equipment', 80); //portátil, hotspot ou Cartão SIM
            $table->text('comments', 200)->nullable();
            $table->string('owner', 60); //quem é o proprietário do equipamento
            $table->string('receivedBy', 60);
            $table->string('state', 40); //Por resolver, resolvido ou entregue
            $table->date('arriveTime');
            $table->date('exitTime')->nullable(); 
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptops');
    }
};
