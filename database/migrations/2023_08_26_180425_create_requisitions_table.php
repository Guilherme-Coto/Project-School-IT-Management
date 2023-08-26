<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    //tabela das requisições, só não se chama request para não ocorrerem conflitos no laravel
    public function up(): void
    {
        Schema::create('requisitions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('equipment', 80); //equipamento requisitado
            $table->text('comments', 200)->nullable(); //comentários
            $table->string('requestBy', 60); //quem requisitou
            $table->string('receivedBy', 60); //quem recebeu
            $table->string('state', 40); //se está por devolver ou não
            $table->date('exitTime'); //horário da requisição
            $table->date('arriveTime')->nullable(); //horário da devolução
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisitions');
    }
};
