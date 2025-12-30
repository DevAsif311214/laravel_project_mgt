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
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // AWS, DigitalOcean, Vultr, etc.
            $table->string('slug')->unique();
            $table->string('logo')->nullable(); // Provider logo URL
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('credentials')->nullable(); // API keys, tokens, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};