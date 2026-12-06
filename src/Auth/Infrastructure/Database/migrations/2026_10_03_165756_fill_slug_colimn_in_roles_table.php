<?php

use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $roles = EloquentRole::all();

            foreach ($roles as $role) {
                $role->slug = Str::slug($role->name);
                $role->save();
            }

            $table->string('slug')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
        });
    }
};
