<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('animal_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('animal_entries', 'documentation')) {
                $table->string('documentation')->nullable()->after('condition');
            }
        });
    }

    public function down(): void
    {
        Schema::table('animal_entries', function (Blueprint $table) {
            if (Schema::hasColumn('animal_entries', 'documentation')) {
                $table->dropColumn('documentation');
            }
        });
    }
};
