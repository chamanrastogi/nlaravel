<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class GenerateModelsWithMigration extends Command
{
    protected $signature = 'app:gen {--force}';

    protected $description = 'Generate models, controllers, migrations, views, datatables, and components.';

    protected string $stubDir = 'resources/views/templates/stubs';

    protected string $crudTemplateDir = 'resources/views/templates/crud';

    protected string $backendViewDir = 'resources/views/backend';

    protected string $componentViewDir = 'resources/views/components/backend/backend_component';

    protected string $controllerDir = 'app/Http/Controllers/Backend';

    protected string $dataTableDir = 'app/DataTables';

    protected string $apiControllerDir = 'app/Http/Controllers/Api';

    protected string $webRoutesPath = 'routes/admin.php';

    protected string $apiRoutesPath = 'routes/api.php';

    protected function configuration(): array
    {
        return [
            'languages' => [
                'id' => ['type' => 'id'],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 100]],
                'code' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'is_default' => ['type' => 'boolean', 'options' => ['default' => false]],
                'is_rtl' => ['type' => 'boolean', 'options' => ['default' => false]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'categories' => [
                'id' => ['type' => 'id'],
                'slug' => ['type' => 'string', 'options' => ['maxLength' => 255, 'unique' => true]],
                'image' => ['type' => 'string', 'options' => ['maxLength' => 255, 'nullable' => true]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'courses' => [
                'id' => ['type' => 'id'],
                'category_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'categories']],
                'slug' => ['type' => 'string', 'options' => ['maxLength' => 255, 'unique' => true]],
                'image' => ['type' => 'string', 'options' => ['maxLength' => 255, 'nullable' => true]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'series' => [
                'id' => ['type' => 'id'],
                'course_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'courses']],
                'slug' => ['type' => 'string', 'options' => ['maxLength' => 255, 'unique' => true]],
                'price' => ['type' => 'decimal', 'options' => ['default' => 0]],
                'is_free' => ['type' => 'boolean', 'options' => ['default' => true]],
                'sale_price' => ['type' => 'decimal', 'options' => ['nullable' => true]],
                'starts_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
                'ends_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'topics' => [
                'id' => ['type' => 'id'],
                'series_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'series']],
                'slug' => ['type' => 'string', 'options' => ['maxLength' => 255, 'unique' => true]],
                'duration_minutes' => ['type' => 'integer', 'options' => ['unsigned' => true]],
                'starts_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
                'ends_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
                'passing_marks' => ['type' => 'decimal', 'options' => ['nullable' => true]],
                'total_questions' => ['type' => 'integer', 'options' => ['nullable' => true, 'unsigned' => true]],
                'calculator' => ['type' => 'boolean', 'options' => ['default' => false]],
                'show_result' => ['type' => 'boolean', 'options' => ['default' => true]],
                'show_solution' => ['type' => 'boolean', 'options' => ['default' => true]],
                'shuffle_questions' => ['type' => 'boolean', 'options' => ['default' => false]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'questions' => [
                'id' => ['type' => 'id'],
                'topic_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'topics']],
                'que_type_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'que_types']],
                'image' => ['type' => 'string', 'options' => ['maxLength' => 255, 'nullable' => true]],
                'marks' => ['type' => 'decimal'],
                'negative_marks' => ['type' => 'decimal', 'options' => ['default' => 0]],
                'correct_option' => ['type' => 'integer', 'options' => ['nullable' => true, 'unsigned' => true]],
                'shuffle_options' => ['type' => 'boolean', 'options' => ['default' => false]],
                'difficulty' => ['type' => 'string', 'options' => ['maxLength' => 50, 'nullable' => true]],
                'status' => ['type' => 'boolean', 'options' => ['default' => true]],
            ],
            'user_attempts' => [
                'id' => ['type' => 'id'],
                'user_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'users']],
                'topic_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'topics']],
                'started_at' => ['type' => 'timestamp'],
                'submitted_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
                'time_taken_seconds' => ['type' => 'integer', 'options' => ['unsigned' => true]],
                'total_questions' => ['type' => 'integer', 'options' => ['unsigned' => true]],
                'attempted_questions' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'correct_answers' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'wrong_answers' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'skipped_answers' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'total_marks' => ['type' => 'decimal'],
                'obtained_marks' => ['type' => 'decimal', 'options' => ['default' => 0]],
                'percentage' => ['type' => 'decimal', 'options' => ['default' => 0]],
                'result_status' => ['type' => 'string', 'options' => ['maxLength' => 20]],
                'status' => ['type' => 'string', 'options' => ['maxLength' => 20, 'default' => 'in_progress']],
            ],
            'user_answers' => [
                'id' => ['type' => 'id'],
                'user_attempt_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'user_attempts']],
                'question_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'questions']],
                'selected_option' => ['type' => 'integer', 'options' => ['nullable' => true, 'unsigned' => true]],
                'is_correct' => ['type' => 'boolean'],
                'is_skipped' => ['type' => 'boolean', 'options' => ['default' => false]],
                'marks_awarded' => ['type' => 'decimal'],
                'answered_at' => ['type' => 'timestamp'],
            ],
            'enrollments' => [
                'id' => ['type' => 'id'],
                'user_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'users']],
                'series_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'series']],
                'payment_status' => ['type' => 'string', 'options' => ['maxLength' => 20, 'default' => 'pending']],
                'amount' => ['type' => 'decimal'],
                'enrolled_at' => ['type' => 'timestamp'],
                'expires_at' => ['type' => 'timestamp', 'options' => ['nullable' => true]],
            ],
            'question_import_logs' => [
                'id' => ['type' => 'id'],
                'user_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'users']],
                'file_name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'total_rows' => ['type' => 'integer', 'options' => ['unsigned' => true]],
                'success_count' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'error_count' => ['type' => 'integer', 'options' => ['unsigned' => true, 'default' => 0]],
                'errors' => ['type' => 'text', 'options' => ['nullable' => true]],
                'status' => ['type' => 'string', 'options' => ['maxLength' => 20, 'default' => 'completed']],
            ],
            'category_translations' => [
                'id' => ['type' => 'id'],
                'category_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'categories']],
                'locale' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'description' => ['type' => 'text', 'options' => ['nullable' => true]],
            ],
            'course_translations' => [
                'id' => ['type' => 'id'],
                'course_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'courses']],
                'locale' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'description' => ['type' => 'text', 'options' => ['nullable' => true]],
            ],
            'series_translations' => [
                'id' => ['type' => 'id'],
                'series_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'series']],
                'locale' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'description' => ['type' => 'text', 'options' => ['nullable' => true]],
                'short_description' => ['type' => 'text', 'options' => ['nullable' => true]],
            ],
            'topic_translations' => [
                'id' => ['type' => 'id'],
                'topic_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'topics']],
                'locale' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'instructions' => ['type' => 'text', 'options' => ['nullable' => true]],
            ],
            'question_translations' => [
                'id' => ['type' => 'id'],
                'question_id' => ['type' => 'foreignId', 'options' => ['constrained' => 'questions']],
                'locale' => ['type' => 'string', 'options' => ['maxLength' => 10]],
                'question_text' => ['type' => 'text'],
                'option_1' => ['type' => 'text', 'options' => ['nullable' => true]],
                'option_2' => ['type' => 'text', 'options' => ['nullable' => true]],
                'option_3' => ['type' => 'text', 'options' => ['nullable' => true]],
                'option_4' => ['type' => 'text', 'options' => ['nullable' => true]],
                'option_5' => ['type' => 'text', 'options' => ['nullable' => true]],
                'solution' => ['type' => 'text', 'options' => ['nullable' => true]],
                'hint' => ['type' => 'text', 'options' => ['nullable' => true]],
            ],
        ];
    }

    public function handle(): int
    {
        foreach ($this->configuration() as $modelName => $fields) {
            $meta = $this->buildMeta($modelName);

            $this->info("\nProcessing: {$meta['studly']}");

            // Keep currently active behavior and include UI generation for add/edit form flow.
            // $this->call('make:model', ['name' => $meta['studly']]);
            // $this->generateController($meta);
            // $this->generateApiController($meta);
            // $this->generateBladeFiles($meta);
            // $this->generateComponent($meta, $fields);
            // $this->appendRoutes($meta);

            // // Optional generation steps:
            // $this->generateMigration($meta, $fields);
            // $this->generateDataTable($meta, $fields);
            $this->createPermissions($meta['lower']);

            $this->info("Completed: {$meta['studly']}");
        }

        return self::SUCCESS;
    }

    protected function buildMeta(string $modelName): array
    {
        $singularSnake = Str::snake(Str::singular($modelName));
        $pluralSnake = Str::snake(Str::plural($modelName));

        return [
            'studly' => Str::studly(Str::singular($modelName)),
            'lower' => Str::lower(Str::singular($modelName)),
            'singular_snake' => $singularSnake,
            'plural_snake' => $pluralSnake,
            // Route::resource/Route::apiResource names are plural.
            'route_resource' => $pluralSnake,
        ];
    }

    protected function generateBladeFiles(array $meta): void
    {
        $targetDir = base_path("{$this->backendViewDir}/{$meta['lower']}");
        $this->ensureDirectoryExists($targetDir);

        $templateSource = base_path($this->crudTemplateDir);

        if (! File::isDirectory($templateSource)) {
            $this->error("Blade template directory not found at: {$templateSource}");

            return;
        }

        $templateFiles = File::glob("{$templateSource}/*.blade.php");

        foreach ($templateFiles as $file) {
            $templateName = Str::before(basename($file), '.blade.php');
            $destPath = "{$targetDir}/{$templateName}_{$meta['lower']}.blade.php";

            if (File::exists($destPath) && ! $this->option('force')) {
                $this->warn("Blade exists: {$templateName}, skipping");

                continue;
            }

            $content = str_replace(
                ['{{ModelStudly}}', '{{ModelLower}}', '{{RouteResource}}'],
                [$meta['studly'], $meta['lower'], $meta['route_resource']],
                File::get($file)
            );

            File::put($destPath, $content);
            $this->info("View created: {$templateName}_{$meta['lower']}");
        }
    }

    protected function generateController(array $meta): void
    {
        $path = base_path("{$this->controllerDir}/{$meta['studly']}Controller.php");
        $stub = base_path("{$this->stubDir}/custom-controller.stub");

        if (File::exists($path) && ! $this->option('force')) {
            $this->warn('Controller exists, skipping');

            return;
        }

        if (! File::exists($stub)) {
            $this->error("Controller stub missing at: {$stub}");

            return;
        }

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}'],
            [$meta['studly'], $meta['lower']],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info('Controller created');
    }

    protected function generateDataTable(array $meta, array $fields): void
    {
        $path = base_path("{$this->dataTableDir}/{$meta['studly']}DataTable.php");
        if (File::exists($path) && ! $this->option('force')) {
            return;
        }

        $stub = base_path("{$this->stubDir}/datatable.stub");
        if (! File::exists($stub)) {
            return;
        }

        $columns = [];
        foreach ($fields as $name => $field) {
            if (in_array($name, ['status', 'action'], true)) {
                continue;
            }
            $title = Str::headline($name);
            $columns[] = "            Column::make('{$name}')->title('{$title}'),";
        }
        $columns[] = "            Column::computed('status'),";
        $columns[] = "            Column::computed('action')->exportable(false)->printable(false)->width(60)->addClass('text-center'),";

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{Columns}}'],
            [$meta['studly'], $meta['lower'], implode("\n", $columns)],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info('DataTable created');
    }

    protected function generateMigration(array $meta, array $fields): void
    {
        $table = $meta['plural_snake'];
        $this->callSilent('make:migration', [
            'name' => "create_{$table}_table",
            '--create' => $table,
        ]);

        $file = $this->getLastMigrationFile();
        if (! $file || ! File::exists($file)) {
            $this->warn('Migration file was not found after generation.');

            return;
        }

        $schema = $this->buildMigrationFields($fields);
        $content = File::get($file);

        $updated = preg_replace(
            '/Schema::create\(.*?\{[\s\S]*?\}\)/m',
            "Schema::create('{$table}', function (Blueprint \$table) {\n{$schema}        });",
            $content
        );

        if ($updated === null) {
            $this->warn('Migration pattern replacement failed.');

            return;
        }

        File::put($file, $updated);
        $this->info('Migration updated');
    }

    protected function buildMigrationFields(array $fields): string
    {
        $lines = ['            $table->id();'];
        foreach ($fields as $name => $field) {
            if ($name === 'id') {
                continue;
            }
            $type = $field['type'];
            $opt = $field['options'] ?? [];

            $col = "\$table->{$type}('{$name}'";
            if ($type === 'decimal') {
                $col .= ', 8, 2'; // default precision
            } elseif (isset($opt['maxLength'])) {
                $col .= ", {$opt['maxLength']}";
            }
            $col .= ')';

            if (! empty($opt['unsigned'])) {
                $col .= '->unsigned()';
            }
            if (! empty($opt['nullable'])) {
                $col .= '->nullable()';
            }
            if (! empty($opt['unique'])) {
                $col .= '->unique()';
            }
            if (! empty($opt['useCurrent'])) {
                $col .= '->useCurrent()';
            }
            if (! empty($opt['constrained'])) {
                $col .= '->constrained(\''.$opt['constrained'].'\')';
            }
            if (array_key_exists('default', $opt)) {
                if ($type === 'boolean') {
                    $val = $opt['default'] ? 1 : 0;
                } elseif (is_numeric($opt['default'])) {
                    $val = $opt['default'];
                } else {
                    $val = "'{$opt['default']}'";
                }
                $col .= "->default({$val})";
            }
            $lines[] = "            {$col};";
        }

        $lines[] = '            $table->timestamps();';
        if (in_array('softDeletes', $fields['id']['options'] ?? [])) {
            $lines[] = '            $table->softDeletes();';
        }

        return implode("\n", $lines)."\n";
    }

    protected function generateComponent(array $meta, array $fields): void
    {
        $path = base_path("{$this->componentViewDir}/{$meta['singular_snake']}-form.blade.php");

        if (File::exists($path) && ! $this->option('force')) {
            $this->warn('Component exists, skipping');

            return;
        }

        $generatedFieldsHtml = $this->buildFormFields($fields, $meta);

        $stubFile = base_path("{$this->stubDir}/component-form.stub");
        if (! File::exists($stubFile)) {
            $this->error("Stub missing: {$stubFile}");

            return;
        }

        $stub = File::get($stubFile);

        $content = str_replace(
            [
                '{{ModelStudly}}',
                '{{ModelLower}}',
                '{{route_name}}',
                '{{generatedFields}}',
                '{!! $generatedFields !!}',
            ],
            [
                $meta['studly'],
                $meta['lower'],
                $meta['route_resource'],
                $generatedFieldsHtml,
                $generatedFieldsHtml,
            ],
            $stub
        );

        $this->ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Component created: {$meta['singular_snake']}-form");
    }

    protected function buildFormFields(array $fields, array $meta): string
    {
        $stubPath = base_path("{$this->stubDir}/form-input.stub");
        if (! File::exists($stubPath)) {
            return '<!-- form-input.stub missing -->';
        }

        $fieldStub = File::get($stubPath);
        $outputHtml = '';

        foreach ($fields as $name => $props) {
            if (in_array($name, ['id', 'created_at', 'updated_at'], true)) {
                continue;
            }

            $label = Str::title(str_replace('_', ' ', $name));
            $type = $props['type'] ?? 'string';
            $isNullable = (bool) ($props['options']['nullable'] ?? false);
            $required = $isNullable ? '' : ' required';
            $valueExpr = "old('{$name}', \${$meta['lower']}?->{$name})";

            if (in_array($type, ['text', 'textarea'], true)) {
                $input = "<x-form.textarea name=\"{$name}\" rows=\"3\" placeholder=\"{$label}\" :value=\"{$valueExpr}\"{$required} />";
            } elseif ($type === 'boolean') {
                $input = "<x-form.checkbox name=\"{$name}\" label=\"{$label}\" :checked=\"old('{$name}', \${$meta['lower']}?->{$name} ?? 0) == 1\" />";
            } else {
                $input = "<x-form.text-input name=\"{$name}\" :value=\"{$valueExpr}\"{$required} placeholder=\"{$label}\" />";
            }

            $outputHtml .= str_replace(
                ['{{field}}', '{{label}}', '{{input}}'],
                [$name, $label, $input],
                $fieldStub
            )."\n";
        }

        return $outputHtml;
    }

    protected function getLastMigrationFile(): ?string
    {
        $files = glob(database_path('migrations/*.php')) ?: [];
        usort($files, static fn (string $a, string $b): int => filemtime($b) <=> filemtime($a));

        return $files[0] ?? null;
    }

    protected function ensureDirectoryExists(string $path): void
    {
        if (! File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }

    protected function createPermissions(string $model): void
    {
        $actions = ['menu', 'create', 'index', 'edit', 'status', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permissionName = strtolower($model).'.'.$action;
            $permission = Permission::firstOrCreate(['name' => $permissionName, 'group_name' => strtolower($model)]);
            $permissions[] = $permission;
        }

        $user = User::find(1);

        if ($user && $user->roles) {
            foreach ($user->roles as $role) {
                $role->givePermissionTo($permissions);
                $this->info('Permissions assigned to role: '.$role->name);
            }
        } else {
            $this->warn('No authenticated user or user role found.');
        }

        $this->info("Permissions created for model: {$model}");
    }

    protected function generateApiController(array $meta): void
    {
        $path = base_path("{$this->apiControllerDir}/{$meta['studly']}ApiController.php");
        $stub = base_path("{$this->stubDir}/api-controller.stub");

        if (File::exists($path) && ! $this->option('force')) {
            $this->warn('API Controller exists, skipping');

            return;
        }

        if (! File::exists($stub)) {
            $this->error("API Controller stub missing at: {$stub}");

            return;
        }

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{ModelPlural}}'],
            [$meta['studly'], $meta['lower'], $meta['plural_snake']],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info('API Controller created');
    }

    protected function appendRoutes(array $meta): void
    {
        $routesChanged = false;

        $webPath = base_path($this->webRoutesPath);
        $webController = "\\App\\Http\\Controllers\\Backend\\{$meta['studly']}Controller::class";
        $webRouteString = "Route::resource('{$meta['route_resource']}', {$webController});";

        if (File::exists($webPath)) {
            $webContent = File::get($webPath);
            if (! str_contains($webContent, "{$meta['studly']}Controller")) {
                File::append($webPath, "\n".$webRouteString);
                $this->info('Web route added.');
                $routesChanged = true;
            }
        }

        $apiPath = base_path($this->apiRoutesPath);
        if (File::exists($apiPath)) {
            $apiController = "\\App\\Http\\Controllers\\Api\\{$meta['studly']}ApiController::class";
            $apiRouteString = "Route::apiResource('{$meta['route_resource']}', {$apiController});";

            $apiContent = File::get($apiPath);
            if (! str_contains($apiContent, "{$meta['studly']}ApiController")) {
                File::append($apiPath, "\n".$apiRouteString);
                $this->info('API route added.');
                $routesChanged = true;
            }
        }

        if ($routesChanged) {
            $this->info('Clearing route cache...');
            $this->callSilent('route:clear');
            $this->info('Routes synchronized successfully.');
        }
    }
}
