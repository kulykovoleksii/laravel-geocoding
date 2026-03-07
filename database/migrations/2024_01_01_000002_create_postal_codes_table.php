<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('postal_codes')) {
            return;
        }

        Schema::create('postal_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('country_code', 2);
            $table->unsignedInteger('region_id')->nullable();
            $table->string('street')->nullable();
            $table->string('district')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index('country_code');
            $table->index('region_id');
            $table->index(['latitude', 'longitude']);

            $table->foreign('region_id')->references('id')->on('regions')->onDelete('SET NULL');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postal_codes');
    }
};