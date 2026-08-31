<?php

declare(strict_types=1);

namespace App\Admin\Console\Commands;

use App\Admin\Services\Menu\MenuService;
use App\Admin\Services\Permission\PermissionService;
use App\Admin\Support\ResourceRegistry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Output\OutputInterface;

final class InstallAdminCommand extends Command
{
    protected $signature = 'admin:install';

    protected $description = 'Publish configuration, run migrations, register the provider and seed roles/permissions';

    public function handle(
        ResourceRegistry $registry,
        PermissionService $permissions,
        MenuService $menu,
    ): int {
        $this->info('Installing the Admin engine...');

        // 1. Publish configuration.
        $this->publishConfig();

        // 2. Run admin migrations (admin_modules, menu_items, activity_logs).
        if (! $this->migrationsRan()) {
            $this->call('migrate', ['--path' => 'database/migrations/2026_08_31_000001_create_admin_engine_tables.php']);

            if ($this->output->getVerbosity() === OutputInterface::VERBOSITY_VERBOSE) {
                $this->warn('Admin migrations run.');
            }
        }

        // 3. Generate permissions for detected resources.
        if (config('admin.permissions.auto_generate', true)) {
            $this->generatePermissions($registry, $permissions);
        }

        // 4. Sync menu items from detected resources.
        $menu->syncFromResources();

        // 5. Register service provider (idempotent move to bootstrap file).
        if ($this->confirm('Register the AdminServiceProvider in the application?', true)) {
            $this->registerProvider();
        }

        $this->newLine();
        $this->info('Admin engine installed successfully. Run `php artisan admin:analyze` to review detected resources.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $target = config_path('admin.php');
        if (file_exists($target)) {
            $this->warn('config/admin.php already exists; skipping publish.');

            return;
        }

        $source = base_path('config/admin.php');
        if (file_exists($source)) {
            $this->info('Using existing config/admin.php.');
        }

        $this->call('vendor:publish', ['--tag' => 'admin-config', '--force' => true]);
    }

    private function migrationsRan(): bool
    {
        return Schema::hasTable('admin_modules');
    }

    private function generatePermissions(ResourceRegistry $registry, PermissionService $permissions): void
    {
        $names = [];
        foreach ($registry->all() as $resource) {
            $names = array_merge($names, $permissions->generateForResource($resource->name));
        }

        $names = array_values(array_unique($names));
        $created = $permissions->ensurePermissions($names);

        $this->info('Permissions ensured: '.count($names).' ('.count($created).' created).');
    }

    private function registerProvider(): void
    {
        $provider = 'App\\Admin\\AdminServiceProvider::class';
        $bootstrap = base_path('bootstrap/providers.php');
        $path = $this->providersFile();

        $php = file_get_contents($path);
        if ($php === false) {
            $this->error('Could not read providers file.');

            return;
        }

        if (str_contains($php, 'AdminServiceProvider')) {
            $this->warn('AdminServiceProvider already registered.');

            return;
        }

        $content = trim($php);
        // Insert before final closing brace.
        $content = preg_replace('/\s*\]\s*$/', ",\n    {$provider}\n]", $content);
        file_put_contents($path, $content);

        $this->info('AdminServiceProvider registered in bootstrap/providers.php.');
    }

    private function providersFile(): string
    {
        $path = base_path('bootstrap/providers.php');
        if (file_exists($path)) {
            return $path;
        }

        return base_path('bootstrap/app.php');
    }
}
