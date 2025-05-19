<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class GenerateModelsWithMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:gen';

    public $folder;

    public $folder_path;

    public $component_folder;

    protected $description = 'Generate multiple models with resource controller methods and migration';

    public function __construct()
    {
        parent::__construct();
        $this->folder_path = 'backend';
        $this->folder = '';
        $this->component_folder = 'backend_component';
    }

    // protected $hidden = true; //Hide your custom command
    public function handle()
    {

        // Define the models and their fields with types and options
        $models = [
            'colony' => [
                'id' => ['type' => 'id', 'options' => []],
                'name' => ['type' => 'string', 'options' => ['nullable' => false, 'length' => 100]],
                'status' => ['type' => 'boolean', 'options' => ['default' => 0]],
            ],

        ];

        // Loop through the models and create each one with migration and resource methods
        foreach ($models as $model => $fields) {
            $form_name = ucfirst($model).'Form';
            // Create the model with migration and resource options
            $this->call('make:controller', [
                'name' => 'Backend/'.Str::ucfirst($model).'Controller',
                '--resource' => true,
                '--model' => Str::ucfirst($model),
            ]);
            $this->call('make:migration', [
                'name' => 'create_'.Str::snake(Str::plural($model)).'_table',
                '--create' => Str::snake(Str::plural($model)),
            ]);
            // Create Export Table
            // $this->call('make:export', [
            //     'name' => Str::ucfirst($model)."Export",
            //     '--model' => Str::ucfirst($model)
            // ]);

            // Create Import Table
            // $this->call('make:import', [
            //     'name' => Str::ucfirst($model)."Import",
            //     '--model' => Str::ucfirst($model)
            // ]);

            // Create custom Blade files
            $this->createBladeFiles(strtolower($model));
            $this->createPermissions($model);
            $this->createComponentWithDummyData($form_name, strtolower($model));

            // Update the migration file with the specified fields
            $this->addFieldsToMigration($model, $fields);
            $this->info("Model $model , $form_name, Migartion created successfully with migration and resource controller methods.");
        }
    }

    protected function addFieldsToMigration($model, $fields)
    {
        // Get the last migration file created
        $migrationFile = $this->getLastMigrationFile();

        // Prepare the fields to be added to the migration
        $fieldLines = '';
        foreach ($fields as $field => $properties) {
            $line = "\$table->{$properties['type']}('{$field}'"; // Start line

            // Add maxLength if it exists
            if (isset($properties['options']['maxLength'])) {
                $maxLength = $properties['options']['maxLength'];
                $line .= ", {$maxLength}"; // Append maxLength
            }
            // Add options
            if (isset($properties['options'])) {
                foreach ($properties['options'] as $option => $value) {
                    if ($option === 'default') {
                        $line .= ")->default({$value}"; // Default value
                    } elseif ($option === 'nullable' && $value) {
                        $line .= ')->nullable('; // Nullable
                    } elseif ($option === 'useCurrent' && $value) {
                        $line .= ')->useCurrent('; // Use current timestamp
                    }
                }
            }

            $line .= ');'; // Close the line with a semicolon
            $fieldLines .= "\n".$line; // Append to field lines
        }

        // Read the migration file content
        $migrationContent = file_get_contents($migrationFile);
        $model = Str::lower(Str::plural($model));
        // Prepare the new content with fields, excluding the default id and timestamps
        $newMigrationContent = preg_replace(
            '/Schema::create\(\s*\'(.*?)\'\s*,\s*function\s*\(Blueprint\s*\$table\)\s*{[^}]*?}/',
            "Schema::create('$model', function (Blueprint \$table) {\n$fieldLines\n}",
            $migrationContent
        );

        // Write the updated content back to the migration file
        file_put_contents($migrationFile, $newMigrationContent);
    }

    protected function getLastMigrationFile()
    {
        $files = glob(database_path('migrations/*.php'));

        return end($files);
    }

    protected function createPermissions(string $model)
    {
        $actions = ['menu', 'create', 'index', 'edit', 'status', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permissionName = strtolower($model).'.'.$action;

            // Create permission if it doesn't exist
            $permission = Permission::firstOrCreate(['name' => $permissionName, 'group_name' => 'web']);

            $permissions[] = $permission;
        }

        // Assign permissions to the current user's role
        $user = User::find(1);

        if ($user && $user->roles) {
            foreach ($user->roles as $role) {
                $role->givePermissionTo($permissions);
                $this->info('Permissions assigned to role: '.$role->name);
            }
        } else {
            $this->warn('No authenticated user or user role found.');
        }

        $this->info("Permissions created for model: $model");
    }

    protected function createBladeFiles($name)
    {
        $bladeDirectory = resource_path("views/backend/{$name}");

        if (! File::exists($bladeDirectory)) {
            File::makeDirectory($bladeDirectory, 0755, true);
            $this->info("Blade directory created: {$bladeDirectory}");
        }

        // Define paths for the template files
        $filePaths = [
            'add' => resource_path('views/templates/create.blade.php'),
            'edit' => resource_path('views/templates/edit.blade.php'),
            'all' => resource_path('views/templates/show.blade.php'),
        ];

        // Loop through the array to create each Blade file
        foreach ($filePaths as $type => $path) {
            if (File::exists($path)) {
                $bladeContent = File::get($path);
                File::put("{$bladeDirectory}/{$type}_{$name}.blade.php", $bladeContent);
                $this->info("Blade file created: {$bladeDirectory}/{$type}_{$name}.blade.php");
            } else {
                $this->error("Template file not found: {$path}");
            }
        }
    }

    protected function createComponentWithDummyData($form_name, $model)
    {
        // Call the make:component command to create only the component class
        $this->call('make:component', [
            'name' => "{$this->folder_path}/{$this->component_folder}/{$form_name}",
            '--inline' => true,
        ]);

        $slug = $model.'-form';

        // Define the target path to manually create the blade file
        $componentPath = resource_path("views/components/{$this->folder_path}/{$this->component_folder}/{$slug}.blade.php");
        $componentDirectory = dirname($componentPath);

        // Ensure the directory exists
        if (! File::exists($componentDirectory)) {
            File::makeDirectory($componentDirectory, 0755, true);
        }

        $dummyTemplatePath = resource_path('views/templates/component-form.blade.php');

        // Check if the dummy template exists
        if (File::exists($dummyTemplatePath)) {
            $bladeContent = File::get($dummyTemplatePath);

            // Create the view file manually
            File::put($componentPath, $bladeContent);
            $this->info("Blade component view created: {$componentPath}");
        } else {
            $this->error("Dummy template file not found: {$dummyTemplatePath}");
        }
    }
}
