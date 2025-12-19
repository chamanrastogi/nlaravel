<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateModelsWithMigration extends Command
{
    protected $signature = 'app:gen {--force}';

    protected $description = 'Generate models, controllers, migrations, views, datatables, and components.';

    protected string $folderPath = 'backend';

    protected string $componentFolder = 'backend_component';

    /**
     * MODEL FIELD CONFIGURATIONS
     */
    protected function configuration(): array
    {
        return [
            'proxy_type' => [
                'id' => ['type' => 'id'],
                'name' => ['type' => 'string', 'options' => ['maxLength' => 100]],
                'slug' => ['type' => 'string', 'options' => ['maxLength' => 100, 'unique' => true]],
                'display_name' => ['type' => 'string', 'options' => ['maxLength' => 255]],
                'description' => ['type' => 'text', 'options' => ['nullable' => true]],
                'billing_model' => [
                    'type' => 'enum',
                    'options' => [
                        'values' => ['per_ip', 'per_gb', 'flat'],
                        'default' => 'per_ip',
                        'nullable' => false,
                    ],
                ],
                'protocols' => ['type' => 'json', 'options' => ['nullable' => true]],
                'status' => ['type' => 'boolean', 'options' => ['default' => 0]],
                'created_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
                'updated_at' => ['type' => 'timestamp', 'options' => ['useCurrent' => true]],
            ],
        ];
    }

    /**
     * MAIN HANDLER
     */
    public function handle()
    {
        foreach ($this->configuration() as $modelName => $fields) {
            $meta = [
                'name' => $modelName,
                'studly' => Str::studly(Str::singular($modelName)),
                'lower' => Str::lower($modelName),
                'plural_snake' => Str::snake(Str::plural($modelName)),
                'singular_snake' => Str::snake(Str::singular($modelName)),
            ];

            $this->info("\n🛠 Processing: {$meta['studly']}");

            $this->call('make:model', ['name' => $meta['studly']]);

            $this->generateController($meta);
            $this->generateMigration($meta, $fields);
            $this->generateDataTable($meta);
            $this->generateBladeFiles($meta);
            $this->generateComponent($meta, $fields);

            $this->info("✅ Completed: {$meta['studly']}");
        }
    }

    /**
     * CONTROLLER GENERATION
     */
    protected function generateController(array $meta): void
    {
        $controllerName = "{$meta['studly']}Controller";
        $path = app_path("Http/Controllers/Backend/{$controllerName}.php");
        $stub = base_path('resources/views/templates/stubs/custom-controller.stub');

        if (File::exists($path) && ! $this->option('force')) {
            $this->warn('⏭ Controller exists, skipping');

            return;
        }

        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}'],
            [$meta['studly'], $meta['lower']],
            File::get($stub)
        );

        $this->ensureDirectoryExists(dirname($path));
        File::put($path, $content);

        $this->info("📦 Controller created: $controllerName");
    }

    /**
     * MIGRATION GENERATION
     */
    protected function generateMigration(array $meta, array $fields): void
    {
        $table = $meta['plural_snake'];
        $name = "create_{$table}_table";

        $this->callSilent('make:migration', [
            'name' => $name,
            '--create' => $table,
        ]);

        $file = $this->getLastMigrationFile();
        $schema = $this->buildMigrationFields($fields);
        $content = File::get($file);

        $updated = preg_replace(
            '/Schema::create\(.*?\{[\s\S]*?\}\);/m',
            "Schema::create('{$table}', function (Blueprint \$table) {\n{$schema}        });",
            $content
        );

        File::put($file, $updated);

        $this->info("📦 Migration updated: $table");
    }

    /**
     * DATATABLE GENERATION
     */
    protected function generateDataTable(array $meta): void
    {
        $this->callSilent('datatables:make', [
            'name' => $meta['studly'],
        ]);
        $this->info('📦 DataTable created');
    }

    /**
     * CRUD BLADE PAGE GENERATION
     */
    protected function generateBladeFiles(array $meta): void
    {
        $dir = resource_path("views/backend/{$meta['lower']}");
        $this->ensureDirectoryExists($dir);

        $templateDir = resource_path('views/templates/crud');
        $templateFiles = File::glob("{$templateDir}/*.blade.php");

        foreach ($templateFiles as $file) {
            $name = Str::before(basename($file), '.blade.php');
            $dest = "{$dir}/{$name}_{$meta['lower']}.blade.php";

            if (File::exists($dest) && ! $this->option('force')) {
                continue;
            }

            $content = str_replace(
                ['{{ModelStudly}}', '{{ModelLower}}'],
                [$meta['studly'], $meta['lower']],
                File::get($file)
            );

            File::put($dest, $content);
        }

        $this->info('🧱 CRUD views created');
    }

    /**
     * AUTOGENERATED COMPONENT FIELDS
     */
    protected function buildFormFields(array $fields, array $meta): string
    {
        $stub = File::get(resource_path('stubs/form-input.stub'));
        $out = '';

        foreach ($fields as $name => $props) {
            if (in_array($name, ['id', 'created_at', 'updated_at'])) {
                continue;
            }

            $label = Str::title(str_replace('_', ' ', $name));
            $type = $props['type'] ?? 'string';

            // AUTO FIELD GENERATION
            if ($type === 'text') {
                $input = "<x-form.textarea name=\"{$name}\" rows=\"3\">{{ \$isEdit ? \${$meta['lower']}->{$name} : '' }}</x-form.textarea>";
            } elseif ($type === 'boolean') {
                $input = "<x-form.checkbox name=\"{$name}\" label=\"{$label}\" :checked=\"\$isEdit && \${$meta['lower']}->{$name}\" />";
            } elseif ($type === 'enum') {
                $options = implode("','", $props['options']['values']);
                $input = "<x-form.select name=\"{$name}\" :options=\"['{$options}']\" :selected=\"\$isEdit ? \${$meta['lower']}->{$name} : null\" />";
            } elseif ($type === 'json') {
                $input = "<x-form.textarea name=\"{$name}\" rows=\"3\">{{ \$isEdit ? json_encode(\${$meta['lower']}->{$name}) : '' }}</x-form.textarea>";
            } elseif ($type === 'integer' || $type === 'number') {
                $input = "<x-form.text-input type=\"number\" name=\"{$name}\" :value=\"\$isEdit ? \${$meta['lower']}->{$name} : ''\" />";
            } else {
                $input = "<x-form.text-input name=\"{$name}\" :value=\"\$isEdit ? \${$meta['lower']}->{$name} : ''\" />";
            }

            $out .= str_replace(
                ['{{field}}', '{{label}}', '{{input}}'],
                [$name, $label, $input],
                $stub
            )."\n\n";
        }

        return $out;
    }

    /**
     * COMPONENT GENERATION
     */
    protected function generateComponent(array $meta, array $fields): void
    {
        $this->callSilent('make:component', [
            'name' => "{$this->folderPath}/{$this->componentFolder}/{$meta['studly']}Form",
            '--inline' => true,
        ]);

        $generatedFields = $this->buildFormFields($fields, $meta);

        $template = File::get(resource_path('stubs/component-form.stub'));
        $content = str_replace(
            ['{{ModelStudly}}', '{{ModelLower}}', '{{generatedFields}}'],
            [$meta['studly'], $meta['lower'], $generatedFields],
            $template
        );

        $path = resource_path("views/components/{$this->folderPath}/{$this->componentFolder}/{$meta['lower']}-form.blade.php");
        $this->ensureDirectoryExists(dirname($path));

        File::put($path, $content);

        $this->info("🧩 Component created: {$meta['lower']}-form");
    }

    /**
     * MIGRATION BUILDER (ENUM SUPPORT)
     */
    protected function buildMigrationFields(array $fields): string
    {
        $lines = ['            $table->id();'];

        foreach ($fields as $name => $field) {

            if ($name === 'id') {
                continue;
            }

            $type = $field['type'];
            $opt = $field['options'] ?? [];

            if ($type === 'enum') {
                $values = implode("','", $opt['values']);
                $col = "\$table->enum('{$name}', ['{$values}'])";
            } else {
                $col = "\$table->{$type}('{$name}'";
                if (isset($opt['maxLength'])) {
                    $col .= ", {$opt['maxLength']}";
                }
                $col .= ')';
            }

            if (! empty($opt['nullable'])) {
                $col .= '->nullable()';
            }
            if (! empty($opt['unique'])) {
                $col .= '->unique()';
            }
            if (! empty($opt['index'])) {
                $col .= '->index()';
            }
            if (! empty($opt['useCurrent'])) {
                $col .= '->useCurrent()';
            }

            if (array_key_exists('default', $opt)) {
                $val = is_numeric($opt['default']) ? $opt['default'] : "'{$opt['default']}'";
                $col .= "->default({$val})";
            }

            $lines[] = "            {$col};";
        }

        return implode("\n", $lines)."\n";
    }

    protected function getLastMigrationFile(): ?string
    {
        $files = glob(database_path('migrations/*.php'));
        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        return $files[0] ?? null;
    }

    protected function ensureDirectoryExists(string $path): void
    {
        if (! File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }
}
