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
        Schema::create('tahap_trl', function (Blueprint $table) {
            $table->id();
            $table->string('kod')->unique();  // e.g. 'TRL 1'
            $table->string('nama');           // e.g. 'Basic Technology Research'
            $table->unsignedInteger('susunan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tahap_trl');
    }
};
