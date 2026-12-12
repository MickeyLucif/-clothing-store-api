<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Product permissions follow the auth module format
 * `<module>.<subject>_<action>`. Rows are renamed in place, so the
 * permissions already granted to roles are kept.
 */
return new class () extends Migration {
    /** @var array<string, string> */
    private array $names = [
        'product.view_products' => 'product.products_view',
        'product.create_products' => 'product.products_create',
        'product.update_products' => 'product.products_update',
        'product.delete_products' => 'product.products_delete',
    ];

    public function up(): void
    {
        foreach ($this->names as $old => $new) {
            DB::table('permissions')->where('name', $old)->update(['name' => $new]);
        }
    }

    public function down(): void
    {
        foreach ($this->names as $old => $new) {
            DB::table('permissions')->where('name', $new)->update(['name' => $old]);
        }
    }
};
