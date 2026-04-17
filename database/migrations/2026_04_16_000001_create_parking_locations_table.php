<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->integer('total_slots')->default(0);
            $table->integer('available_slots')->default(0);
            $table->decimal('hourly_rate', 10, 2)->default(0);
            $table->time('open_time')->default('00:00:00');
            $table->time('close_time')->default('23:59:59');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_locations');
    }
};
