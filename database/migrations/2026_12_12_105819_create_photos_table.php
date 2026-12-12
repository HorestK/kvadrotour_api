<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('photoable_type');
            $table->bigInteger('photoable_id');
            $table->string('path');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
