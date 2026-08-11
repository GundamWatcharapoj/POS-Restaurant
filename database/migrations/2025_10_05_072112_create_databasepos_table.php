<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('databasepos', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('category', 50);
            $table->decimal('price', 10, 2);
            $table->string('image', 255);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->string('note', 255);
            $table->enum('status', ['available', 'unavailable'])->default('available');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('databasepos');
    }
};
