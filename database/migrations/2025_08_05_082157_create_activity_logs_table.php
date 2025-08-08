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
    Schema::create('activity_logs', function (Blueprint $table) {
    $table->id();
    $table->string('loggable_type'); // nama model (AnimalEntry atau AnimalExit)
    $table->unsignedBigInteger('loggable_id'); // ID model
    $table->string('activity'); // contoh: "Hewan selesai karantina"
    $table->text('notes')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
