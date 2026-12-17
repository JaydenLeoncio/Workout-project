<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['Ontbijt', 'Lunch', 'Diner', 'Snack']);
            $table->date('eaten_on');
            $table->unsignedSmallInteger('calories')->nullable();
            $table->decimal('protein', 6, 1)->nullable();
            $table->decimal('carbs', 6, 1)->nullable();
            $table->decimal('fat', 6, 1)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
