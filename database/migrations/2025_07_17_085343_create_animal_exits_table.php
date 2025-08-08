<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('animal_exits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained()->onDelete('cascade');
            $table->date('exit_date');
            $table->string('reason');
            $table->string('destination')->nullable(); // hanya satu kali
            $table->text('notes')->nullable();         // hanya satu kali
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animal_exits');
    }
};
