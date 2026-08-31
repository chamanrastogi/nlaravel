<?php

declare(strict_types=1);

namespace App\Admin\Console\Commands;

use App\Admin\Support\DatabaseSchemaAnalyzer;
use Illuminate\Console\Command;

final class AnalyzeDatabaseCommand extends Command
{
    protected $signature = 'admin:analyze';

    protected $description = 'Analyze the current database/migrations and display detected admin resources';

    public function handle(DatabaseSchemaAnalyzer $analyzer): int
    {
        $this->info('Analyzing database schema...');

        $tables = $analyzer->tables();
        $excluded = (array) config('admin.excluded_tables', []);

        if ($tables === []) {
            $this->warn('No tables detected. Ensure the database has been migrated.');

            return self::FAILURE;
        }

        $this->table(
            ['Table', 'Columns', 'Relationships', 'Status'],
            array_map(function (array $table) use ($excluded) {
                $excludedStatus = in_array($table['name'], $excluded, true)
                    ? 'EXCLUDED'
                    : 'RESOURCE';

                return [
                    $table['name'],
                    count($table['columns']),
                    count($table['foreign_keys'] ?? []),
                    $excludedStatus,
                ];
            }, $tables),
        );

        $this->newLine();
        $this->info('Run `php artisan admin:install` to generate the admin configuration.');

        return self::SUCCESS;
    }
}
