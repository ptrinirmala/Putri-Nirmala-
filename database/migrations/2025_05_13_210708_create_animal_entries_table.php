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
    Schema::create('animal_entries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('animal_id')->constrained('animals')->onDelete('cascade');
        $table->date('entry_date');
        $table->string('origin')->nullable();
        $table->string('information')->nullable();
        $table->string('documentation')->nullable()->after('information');
        $table->timestamps();

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal_entries');
    }
};
