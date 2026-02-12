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
        Schema::create('etudiant', function (Blueprint $table) {
            $table->string("matricule",12)->primary();
            $table->string("nom",255);
            $table->string("prenom,255")->nullable();
            $table->string("sexe",1)->default("F");
            $table->string("email",255)->unique();
            $table->string("telephone",20)->nullable();
            $table->string("login",255);
            $table->string("password",255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiant');
    }
};
