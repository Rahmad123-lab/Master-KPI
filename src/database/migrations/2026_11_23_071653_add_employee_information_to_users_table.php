<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('level', 50)->nullable()->after('role');
            $table->string('category', 100)->nullable()->after('level');
            $table->string('position', 100)->nullable()->after('category');
            $table->string('division', 100)->nullable()->after('position');
            $table->string('department', 150)->nullable()->after('division');
            $table->date('join_date')->nullable()->after('department');
            $table->enum('employment_status', ['active', 'resigned'])
                ->default('active')
                ->after('join_date');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'level',
                'category',
                'position',
                'division',
                'department',
                'join_date',
                'employment_status',
            ]);
        });
    }
};
