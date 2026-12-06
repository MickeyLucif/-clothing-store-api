<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedInteger('stock')->default(0)->after('price');
            $table->boolean('is_published')->default(false)->after('stock');

            $table->unique('slug');
            $table->index('is_published');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex(['is_published']);
            $table->dropUnique(['slug']);

            $table->dropColumn(['stock', 'is_published']);
        });
    }
};
