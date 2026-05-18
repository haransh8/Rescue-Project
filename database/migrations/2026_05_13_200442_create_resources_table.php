<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnDelete()->index();
            $table->enum('type', ['vehicle', 'personnel', 'equipment']);
            $table->string('name');
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('status', ['available', 'deployed', 'maintenance'])->default('available')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
