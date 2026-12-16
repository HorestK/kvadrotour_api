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
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id', 'brand_vehicle_id_fk')
                ->references('id')->on('brands');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_per_hour');
            $table->decimal('deposit');
            $table->tinyInteger('number_of_seats');
            $table->integer('age_limit');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
