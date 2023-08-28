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
        //esta é a tabela da página Computadores
        Schema::create('computers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('hostname', 30);
            $table->string('macadress', 90);
            $table->text('comments', 200)->nullable(); //comentários caso hajam
            $table->string('state', 20); //com ou sem problemas
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
};
