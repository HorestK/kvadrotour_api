<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id', 'category_vehicle_id_fk')
                ->references('id')->on('vehicle_categories');
            $table->string('model');
            $table->string('brand')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price_per_hour');
            $table->decimal('deposit');
            $table->tinyInteger('number_of_seats');
            $table->integer('age_limit');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
