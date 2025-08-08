<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('animal_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('animal_entries', 'origin')) {
                $table->string('origin')->nullable();
            }

            if (!Schema::hasColumn('animal_entries', 'condition')) {
        
            }
        });
    }

    public function down(): void
    {
        Schema::table('animal_entries', function (Blueprint $table) {
            if (Schema::hasColumn('animal_entries', 'origin')) {
                $table->dropColumn('origin');
            }

            if (Schema::hasColumn('animal_entries', 'condition')) {
                $table->dropColumn('condition');
            }
        });
    }
};
