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
        Schema::create('traitement', function (Blueprint $table) {
            $table->string("code",10);
            $table->unsignedBigInteger("id");
            $table->date("date_req")->default(now());
            $table->text("contenu",500);
            $table->string("statut")->default(0);
            $table->unsignedBigInteger("service");
            $table->foreign("id")->references("id")->on("service");
            $table->foreign("code")->references("code")->on("rquete");
            $table->foreign("service")->references("id")->on("service");
            $table->primary(["code","id"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traitement');
    }
};
