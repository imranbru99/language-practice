<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phrase_drills', function (Blueprint $table) {
            $table->id();
            $table->string('phrase');
            $table->string('language');
            $table->text('attempt')->nullable();
            $table->boolean('accepted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phrase_drills');
    }
};
