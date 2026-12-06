<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Permissions become guard-agnostic: the name alone identifies a
 * permission, and guard scoping stays on roles.
 */
return new class () extends Migration {
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->dropUnique(['name', 'guard_name']);
            $table->dropColumn('guard_name');

            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->dropUnique(['name']);

            $table->string('guard_name')->default('admin')->after('name');
            $table->unique(['name', 'guard_name']);
        });
    }
};
