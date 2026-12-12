<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_attribute', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->foreign('vehicle_id', 'attribute_vehicle_id_fk')
                ->references('id')->on('vehicles')->onDelete('cascade');
            $table->string('name');
            $table->string('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_attribute');
    }
};
