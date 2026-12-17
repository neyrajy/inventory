
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SmartStock tables that must belong to an organisation.
     */
    private array $tenantTables = [
        'smartstock_categories',
        'smartstock_stores',
        'smartstock_items',
        'smartstock_suppliers',
        'smartstock_movements',
        'smartstock_assets',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('organizations')) {
            throw new RuntimeException(
                'The organizations table does not exist. SmartStock migration stopped.'
            );
        }

        /*
         * STEP 1: Validate existing tenant ownership.
         * Never guess which organisation owns an existing record.
         */
        foreach ($this->tenantTables as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException(
                    "Required SmartStock table {$table} does not exist."
                );
            }

            if (! Schema::hasColumn($table, 'organization_id')) {
                throw new RuntimeException(
                    "{$table} has no organization_id column."
                );
            }

            $invalidOwnership = DB::table($table)
                ->whereNull('organization_id')
                ->orWhereNotIn(
                    'organization_id',
                    DB::table('organizations')->select('id')
                )
                ->exists();

            if ($invalidOwnership) {
                throw new RuntimeException(
                    "Migration stopped: {$table} contains records with a missing "
                    . "or invalid organization_id. Assign each record to its "
                    . "correct organisation before running this migration."
                );
            }
        }

        /*
         * STEP 2: Check for duplicate values that would violate
         * the new organisation-based unique constraints.
         */
        $this->assertNoDuplicates(
            'smartstock_categories',
            ['organization_id', 'name']
        );

        $this->assertNoDuplicates(
            'smartstock_stores',
            ['organization_id', 'code']
        );

        $this->assertNoDuplicates(
            'smartstock_items',
            ['organization_id', 'sku']
        );

        $this->assertNoDuplicates(
            'smartstock_assets',
            ['organization_id', 'asset_code']
        );

        /*
         * STEP 3: Create generic organisation locations.
         */
        if (! Schema::hasTable('smartstock_locations')) {
            Schema::create('smartstock_locations', function (Blueprint $table) {
                $table->id();

                $table->foreignId('organization_id')
                    ->constrained('organizations')
                    ->cascadeOnDelete();

                $table->string('name', 150);
                $table->string('code', 60);
                $table->string('location_type', 40)->default('branch');
                $table->text('address')->nullable();
                $table->string('contact_person')->nullable();
                $table->string('phone', 40)->nullable();
                $table->boolean('is_active')->default(true);

                $table->timestamps();

                $table->unique(
                    ['organization_id', 'code'],
                    'ss_locations_org_code_uq'
                );

                $table->index(
                    ['organization_id', 'name'],
                    'ss_locations_org_name_idx'
                );
            });
        }

        /*
         * STEP 4: Upgrade the six existing SmartStock tables.
         */
        foreach ($this->tenantTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                // Remove school-specific unique constraints.
                switch ($tableName) {
                    case 'smartstock_categories':
                        $table->dropUnique(
                            'smartstock_categories_school_id_name_unique'
                        );
                        break;

                    case 'smartstock_stores':
                        $table->dropUnique(
                            'smartstock_stores_school_id_code_unique'
                        );
                        break;

                    case 'smartstock_items':
                        $table->dropUnique(
                            'smartstock_items_school_id_sku_unique'
                        );
                        break;

                    case 'smartstock_assets':
                        $table->dropUnique(
                            'smartstock_assets_school_id_asset_code_unique'
                        );
                        break;
                }

                // Remove school-specific indexes.
                if (Schema::hasColumn($tableName, 'school_id')) {
                    if ($tableName === 'smartstock_movements') {
                        $table->dropIndex(
                            'smartstock_movements_school_id_movement_type_index'
                        );
                    } else {
                        $table->dropIndex(
                            "{$tableName}_school_id_index"
                        );
                    }
                }
            });

            // Make organisation ownership mandatory.
            DB::statement(
                "ALTER TABLE `{$tableName}` "
                . "MODIFY `organization_id` BIGINT UNSIGNED NOT NULL"
            );

            // Remove school_id only after ownership validation.
            if (Schema::hasColumn($tableName, 'school_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('school_id');
                });
            }
        }

        /*
         * STEP 5: Add organisation foreign keys and unique constraints.
         */
        Schema::table('smartstock_categories', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_categories_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->unique(
                ['organization_id', 'name'],
                'ss_categories_org_name_uq'
            );
        });

        Schema::table('smartstock_stores', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_stores_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->unique(
                ['organization_id', 'code'],
                'ss_stores_org_code_uq'
            );

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('smartstock_locations')
                ->nullOnDelete();
        });

        Schema::table('smartstock_items', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_items_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->unique(
                ['organization_id', 'sku'],
                'ss_items_org_sku_uq'
            );

            $table->index(
                ['organization_id', 'name'],
                'ss_items_org_name_idx'
            );
        });

        Schema::table('smartstock_suppliers', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_suppliers_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->index(
                ['organization_id', 'name'],
                'ss_suppliers_org_name_idx'
            );
        });

        Schema::table('smartstock_movements', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_movements_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->index(
                ['organization_id', 'movement_type'],
                'ss_movements_org_type_idx'
            );
        });

        Schema::table('smartstock_assets', function (Blueprint $table) {
            $table->foreign('organization_id', 'ss_assets_org_fk')
                ->references('id')->on('organizations')->cascadeOnDelete();

            $table->unique(
                ['organization_id', 'asset_code'],
                'ss_assets_org_code_uq'
            );

            $table->foreignId('location_id')
                ->nullable()
                ->constrained('smartstock_locations')
                ->nullOnDelete();
        });

        /*
         * STEP 6: Add category_type if it has not already been added.
         */
        if (! Schema::hasColumn('smartstock_categories', 'category_type')) {
            Schema::table('smartstock_categories', function (Blueprint $table) {
                $table->string('category_type', 40)
                    ->default('general')
                    ->after('name');
            });
        }
    }

    /**
     * Stop before adding a unique constraint if duplicate values exist.
     */
    private function assertNoDuplicates(string $table, array $columns): void
    {
        $duplicates = DB::table($table)
            ->select($columns)
            ->groupBy($columns)
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicates) {
            throw new RuntimeException(
                "Migration stopped: duplicate values exist in {$table} for "
                . implode(', ', $columns)
                . '. Resolve the duplicates before migrating.'
            );
        }
    }

    public function down(): void
    {
        /*
         * Rollback restores nullable school_id columns for compatibility.
         * Existing school_id values cannot be reconstructed automatically.
         */

        Schema::table('smartstock_assets', function (Blueprint $table) {
            $table->dropForeign('smartstock_assets_location_id_foreign');
            $table->dropColumn('location_id');
            $table->dropUnique('ss_assets_org_code_uq');
            $table->dropForeign('ss_assets_org_fk');
        });

        Schema::table('smartstock_movements', function (Blueprint $table) {
            $table->dropIndex('ss_movements_org_type_idx');
            $table->dropForeign('ss_movements_org_fk');
        });

        Schema::table('smartstock_suppliers', function (Blueprint $table) {
            $table->dropIndex('ss_suppliers_org_name_idx');
            $table->dropForeign('ss_suppliers_org_fk');
        });

        Schema::table('smartstock_items', function (Blueprint $table) {
            $table->dropIndex('ss_items_org_name_idx');
            $table->dropUnique('ss_items_org_sku_uq');
            $table->dropForeign('ss_items_org_fk');
        });

        Schema::table('smartstock_stores', function (Blueprint $table) {
            $table->dropForeign('smartstock_stores_location_id_foreign');
            $table->dropColumn('location_id');
            $table->dropUnique('ss_stores_org_code_uq');
            $table->dropForeign('ss_stores_org_fk');
        });

        Schema::table('smartstock_categories', function (Blueprint $table) {
            $table->dropUnique('ss_categories_org_name_uq');
            $table->dropForeign('ss_categories_org_fk');
        });

        foreach ($this->tenantTables as $tableName) {
            DB::statement(
                "ALTER TABLE `{$tableName}` "
                . "MODIFY `organization_id` BIGINT UNSIGNED NULL"
            );

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->unsignedBigInteger('school_id')->nullable()->index();

                switch ($tableName) {
                    case 'smartstock_categories':
                        $table->unique(
                            ['school_id', 'name'],
                            'smartstock_categories_school_id_name_unique'
                        );
                        break;

                    case 'smartstock_stores':
                        $table->unique(
                            ['school_id', 'code'],
                            'smartstock_stores_school_id_code_unique'
                        );
                        break;

                    case 'smartstock_items':
                        $table->unique(
                            ['school_id', 'sku'],
                            'smartstock_items_school_id_sku_unique'
                        );
                        break;

                    case 'smartstock_assets':
                        $table->unique(
                            ['school_id', 'asset_code'],
                            'smartstock_assets_school_id_asset_code_unique'
                        );
                        break;

                    case 'smartstock_movements':
                        $table->index(
                            ['school_id', 'movement_type'],
                            'smartstock_movements_school_id_movement_type_index'
                        );
                        break;
                }
            });
        }

        Schema::dropIfExists('smartstock_locations');
    }
};
