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
        //esta tabela é responsável por guardar as informações dos registos de manutenções
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('equipment', 80); //equipamento recebido
            $table->text('comments', 200); //comentários
            $table->string('receivedBy', 60); //quem recebeu
            $table->string('state', 40); //se está por resolver, em resolução ou resolvido
            $table->date('arriveTime');
            $table->date('exitTime')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
