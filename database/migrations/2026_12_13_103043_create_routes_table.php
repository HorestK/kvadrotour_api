<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')
                ->references('id')->on('route_categories');
            $table->unsignedBigInteger('difficulty_id');
            $table->foreign('difficulty_id')
                ->references('id')->on('difficulties');
            $table->string('name');
            $table->text('description');
            $table->decimal('distance', 3, 1);
            $table->decimal('duration', 3, 1);
            $table->decimal('price_per_hour');
            $table->unsignedTinyInteger('age_limit');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
