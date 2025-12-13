<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'roles')) {
                $table->renameColumn('roles', 'role');
            } else {
                // If somehow 'roles' doesn't exist, ensure 'role' exists
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role', 32)->default('user')->after('email');
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->renameColumn('role', 'roles');
            }
        });
    }
};
