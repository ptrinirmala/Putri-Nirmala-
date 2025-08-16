<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('animal_exits', function (Blueprint $table) {
            if (!Schema::hasColumn('animal_exits', 'documentation')) {
                $table->string('documentation')->nullable()->after('jumlah');
            }
        });
    }

    public function down(): void {
        Schema::table('animal_exits', function (Blueprint $table) {
            $table->dropColumn('documentation');
        });
    }
};
