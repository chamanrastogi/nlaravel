<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use MongoDB\Client as MongoClient;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $teams = config('permission.teams');
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $pivotRole = $columnNames['role_pivot_key'] ?? 'role_id';
        $pivotPermission = $columnNames['permission_pivot_key'] ?? 'permission_id';

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not loaded. Run [php artisan config:clear] and try again.');
        }
        if ($teams && empty($columnNames['team_foreign_key'] ?? null)) {
            throw new \Exception('Error: team_foreign_key on config/permission.php not loaded. Run [php artisan config:clear] and try again.');
        }

        // If the application's default connection is MongoDB we'll create collections
        // and indexes suitable for MongoDB. Otherwise fall back to SQL schema.
        $defaultDriver = config('database.default');
        $driver = config("database.connections.{$defaultDriver}.driver");

        if ($driver === 'mongodb') {
            $uri = config('database.connections.mongodb.dsn');
            $dbName = config('database.connections.mongodb.database');

            $client = new MongoClient($uri);
            $db = $client->selectDatabase($dbName);

            // Create collections if they don't exist and add unique/indexes
            try {
                $db->createCollection($tableNames['permissions']);
            } catch (\Exception $e) {
                // ignore if exists
            }
            $db->selectCollection($tableNames['permissions'])->createIndex([
                'name' => 1,
                'guard_name' => 1,
            ], ['unique' => true]);

            try {
                $db->createCollection($tableNames['roles']);
            } catch (\Exception $e) {
            }
            $db->selectCollection($tableNames['roles'])->createIndex([
                'name' => 1,
                'guard_name' => 1,
            ], ['unique' => true]);

            // model_has_permissions
            try {
                $db->createCollection($tableNames['model_has_permissions']);
            } catch (\Exception $e) {
            }
            $modelKey = $columnNames['model_morph_key'] ?? 'model_id';
            $db->selectCollection($tableNames['model_has_permissions'])->createIndex([
                $pivotPermission => 1,
                $modelKey => 1,
                'model_type' => 1,
            ], ['unique' => true]);

            // model_has_roles
            try {
                $db->createCollection($tableNames['model_has_roles']);
            } catch (\Exception $e) {
            }
            $db->selectCollection($tableNames['model_has_roles'])->createIndex([
                $pivotRole => 1,
                $modelKey => 1,
                'model_type' => 1,
            ], ['unique' => true]);

            // role_has_permissions
            try {
                $db->createCollection($tableNames['role_has_permissions']);
            } catch (\Exception $e) {
            }
            $db->selectCollection($tableNames['role_has_permissions'])->createIndex([
                $pivotPermission => 1,
                $pivotRole => 1,
            ], ['unique' => true]);
        } else {
            Schema::create($tableNames['permissions'], static function (Blueprint $table) {
                // $table->engine('InnoDB');
                $table->bigIncrements('id'); // permission id
                $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
                $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
                $table->timestamps();

                $table->unique(['name', 'guard_name']);
            });

            Schema::create($tableNames['roles'], static function (Blueprint $table) use ($teams, $columnNames) {
                // $table->engine('InnoDB');
                $table->bigIncrements('id'); // role id
                if ($teams || config('permission.testing')) { // permission.testing is a fix for sqlite testing
                    $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();
                    $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');
                }
                $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
                $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
                $table->timestamps();
                if ($teams || config('permission.testing')) {
                    $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
                } else {
                    $table->unique(['name', 'guard_name']);
                }
            });

            Schema::create($tableNames['model_has_permissions'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotPermission, $teams) {
                $table->unsignedBigInteger($pivotPermission);

                $table->string('model_type');
                $table->unsignedBigInteger($columnNames['model_morph_key']);
                $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

                $table->foreign($pivotPermission)
                    ->references('id') // permission id
                    ->on($tableNames['permissions'])
                    ->onDelete('cascade');
                if ($teams) {
                    $table->unsignedBigInteger($columnNames['team_foreign_key']);
                    $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');

                    $table->primary([$columnNames['team_foreign_key'], $pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                        'model_has_permissions_permission_model_type_primary');
                } else {
                    $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                        'model_has_permissions_permission_model_type_primary');
                }

            });

            Schema::create($tableNames['model_has_roles'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotRole, $teams) {
                $table->unsignedBigInteger($pivotRole);
                $table->string('model_type');
                $table->unsignedBigInteger($columnNames['model_morph_key']);
                $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

                $table->foreign($pivotRole)
                    ->references('id') // role id
                    ->on($tableNames['roles'])
                    ->onDelete('cascade');
                if ($teams) {
                    $table->unsignedBigInteger($columnNames['team_foreign_key']);
                    $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');

                    $table->primary([$columnNames['team_foreign_key'], $pivotRole, $columnNames['model_morph_key'], 'model_type'],
                        'model_has_roles_role_model_type_primary');
                } else {
                    $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                        'model_has_roles_role_model_type_primary');
                }
            });

            Schema::create($tableNames['role_has_permissions'], static function (Blueprint $table) use ($tableNames, $pivotRole, $pivotPermission) {
                $table->unsignedBigInteger($pivotPermission);
                $table->unsignedBigInteger($pivotRole);

                $table->foreign($pivotPermission)
                    ->references('id') // permission id
                    ->on($tableNames['permissions'])
                    ->onDelete('cascade');

                $table->foreign($pivotRole)
                    ->references('id') // role id
                    ->on($tableNames['roles'])
                    ->onDelete('cascade');

                $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
            });
        }

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not found and defaults could not be merged. Please publish the package configuration before proceeding, or drop the tables manually.');
        }

        Schema::drop($tableNames['role_has_permissions']);
        Schema::drop($tableNames['model_has_roles']);
        Schema::drop($tableNames['model_has_permissions']);
        Schema::drop($tableNames['roles']);
        Schema::drop($tableNames['permissions']);
    }
};
