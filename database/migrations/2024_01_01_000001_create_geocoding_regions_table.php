<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('regions')) {
            Schema::create('regions', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->index();
                $table->string('slug');
                $table->unsignedInteger('parent_id')->nullable();
                $table->string('country_code', 2)->nullable();
                $table->string('code', 10)->nullable();
                $table->string('type', 20)->default('city');
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->timestamps();

                $table->unique(['parent_id', 'slug']);
                $table->unique(['parent_id', 'name']);
                $table->index('country_code');
                $table->index('code');
                $table->index('type');
                $table->index(['latitude', 'longitude']);

                $table->foreign('parent_id')->references('id')->on('regions')->onDelete('CASCADE');
            });

            return;
        }

        Schema::table('regions', function (Blueprint $table) {
            if (!Schema::hasColumn('regions', 'country_code')) {
                $table->string('country_code', 2)->nullable()->after('slug');
                $table->index('country_code');
            }
            if (!Schema::hasColumn('regions', 'code')) {
                $table->string('code', 10)->nullable()->after('country_code');
                $table->index('code');
            }
            if (!Schema::hasColumn('regions', 'type')) {
                $table->string('type', 20)->default('city')->after('code');
                $table->index('type');
            }
            if (!Schema::hasColumn('regions', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->index(['latitude', 'longitude']);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};