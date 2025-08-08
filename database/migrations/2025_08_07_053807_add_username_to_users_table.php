<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsernameToUsersTable extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('email');
        });
    }

    public function down(): void
    {
        // SQLite tidak bisa drop column, jadi kita bisa buat pengecekan khusus
        if (Schema::hasColumn('users', 'username')) {
            // Buat tabel baru jika ingin strict, tapi di dev cukup pakai migrate:fresh
        }
    }
}
