<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idols', function (Blueprint $table) {
            $table->id();
            $table->string('idl_name', 100);
            $table->integer('idl_age');
            $table->string('idl_position', 50);
            $table->string('idl_nation', 5);
            $table->unsignedBigInteger('idl_bnd_id');
            $table->timestamps();

            $table->foreign('idl_bnd_id')
                  ->references('id')
                  ->on('bands')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idols');
    }
};