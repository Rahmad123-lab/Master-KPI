<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 30)->nullable()->unique()->after('name');
            $table->string('role', 20)
                ->default('employee')
                ->index()
                ->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_nik_unique');
            $table->dropIndex('users_role_index');
            $table->dropColumn(['nik', 'role']);
        });
    }
};
