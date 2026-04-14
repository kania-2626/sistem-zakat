<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donatur', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->enum('tipe', ['perorangan', 'korporat']);
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();

            $table->unique(['nama', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donatur');
    }
};
