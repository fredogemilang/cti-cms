<?php

namespace App\Services;

use App\Exceptions\PluginDependencyException;
use App\Models\Plugin;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class PluginManager
{
    protected string $pluginPath;

    protected PermissionRegistry $permissionRegistry;

    public function __construct(PermissionRegistry $permissionRegistry)
    {
        $this->pluginPath = base_path('plugins');
        $this->permissionRegistry = $permissionRegistry;

        if (! File::exists($this->pluginPath)) {
            File::makeDirectory($this->pluginPath, 0755, true);
        }
    }

    /**
     * Maximum cumulative uncompressed archive size (100 MB).
     */
    protected const MAX_UNCOMPRESSED_ZIP_BYTES = 104857600;

    /**
     * Scan /plugins directory for any un-registered plugins containing a plugin.json manifest.
     *
     * @return array<int, Plugin>
     */
    public function discoverPlugins(): array
    {
        if (! File::exists($this->pluginPath)) {
            return [];
        }

        $directories = File::directories($this->pluginPath);
        $discovered = [];

        foreach ($directories as $dir) {
            $manifestPath = $dir.'/plugin.json';
            if (! File::exists($manifestPath)) {
                continue;
            }

            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (! is_array($manifest) || ! isset($manifest['name'], $manifest['slug'], $manifest['provider'])) {
                continue;
            }

            $slug = (string) $manifest['slug'];
            if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
                continue;
            }

            $plugin = Plugin::where('slug', $slug)->first();

            if (! $plugin) {
                $plugin = Plugin::create([
                    'name' => $manifest['name'],
                    'slug' => $slug,
                    'version' => $manifest['version'] ?? '1.0.0',
                    'description' => $manifest['description'] ?? null,
                    'author' => $manifest['author'] ?? null,
                    'provider' => $manifest['provider'],
                    'is_active' => false,
                    'installed_at' => now(),
                ]);
            }

            $discovered[] = $plugin;
        }

        return $discovered;
    }

    /**
     * Install a plugin from a zip file.
     */
    public function install(string $zipPath): Plugin
    {
        if (! class_exists('ZipArchive')) {
            throw new Exception('The PHP Zip extension is not enabled. Please enable it in your php.ini configuration.');
        }

        if (filesize($zipPath) > self::MAX_UNCOMPRESSED_ZIP_BYTES) {
            throw new Exception('Plugin zip file exceeds maximum allowed size of 100MB.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new Exception('Failed to open zip file.');
        }

        try {
            $this->validateZipEntries($zip);
        } catch (\Throwable $e) {
            $zip->close();
            throw $e;
        }

        // Extract to temporary location to read manifest
        $tempPath = storage_path('app/temp/plugins/'.uniqid('', true));
        $extracted = $zip->extractTo($tempPath);
        $zip->close();

        if (! $extracted) {
            File::deleteDirectory($tempPath);
            throw new Exception('Failed to extract plugin zip archive.');
        }

        // Find plugin.json
        $files = File::allFiles($tempPath);
        $manifestFile = null;
        foreach ($files as $file) {
            if ($file->getFilename() === 'plugin.json') {
                $manifestFile = $file;
                break;
            }
        }

        if (! $manifestFile) {
            File::deleteDirectory($tempPath);
            throw new Exception('plugin.json not found in the zip file.');
        }

        $manifest = json_decode(file_get_contents($manifestFile->getPathname()), true);
        if (! is_array($manifest) || ! isset($manifest['name'], $manifest['slug'], $manifest['provider'])) {
            File::deleteDirectory($tempPath);
            throw new Exception('Invalid plugin.json manifest.');
        }

        $slug = (string) $manifest['slug'];
        if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
            File::deleteDirectory($tempPath);
            throw new Exception('Plugin slug must contain only lowercase letters, numbers, and hyphens.');
        }

        $realPluginRoot = realpath($this->pluginPath);
        if ($realPluginRoot === false) {
            File::deleteDirectory($tempPath);
            throw new Exception('Plugins root directory could not be resolved.');
        }

        $targetPath = $realPluginRoot.DIRECTORY_SEPARATOR.$slug;
        if (dirname($targetPath) !== $realPluginRoot || basename($targetPath) !== $slug) {
            File::deleteDirectory($tempPath);
            throw new Exception('Invalid plugin target directory.');
        }

        if (File::exists($targetPath)) {
            File::deleteDirectory($tempPath);
            throw new Exception("Plugin with slug '{$slug}' already exists.");
        }

        // Move from temp to target
        $sourceDir = $manifestFile->getPath();
        File::moveDirectory($sourceDir, $targetPath);
        File::deleteDirectory($tempPath);

        $realTargetPath = realpath($targetPath);
        if (
            $realTargetPath === false ||
            ! str_starts_with($realTargetPath.DIRECTORY_SEPARATOR, $realPluginRoot.DIRECTORY_SEPARATOR)
        ) {
            if ($realTargetPath !== false && File::exists($realTargetPath)) {
                File::deleteDirectory($realTargetPath);
            }
            throw new Exception('Installed plugin directory escaped plugins root.');
        }

        // Create DB record
        return Plugin::create([
            'name' => $manifest['name'],
            'slug' => $slug,
            'version' => $manifest['version'] ?? '1.0.0',
            'description' => $manifest['description'] ?? null,
            'author' => $manifest['author'] ?? null,
            'provider' => $manifest['provider'],
            'installed_at' => now(),
        ]);
    }

    /**
     * Validate ZIP archive entries against Zip Slip path traversal and ZIP bomb decompression limits.
     */
    protected function validateZipEntries(ZipArchive $zip): void
    {
        $totalUncompressed = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat === false) {
                throw new Exception('Corrupted zip entry detected.');
            }

            $entryName = (string) ($stat['name'] ?? $zip->getNameIndex($i));
            $normalized = str_replace('\\', '/', $entryName);

            if (
                str_contains($normalized, "\0") ||
                str_starts_with($normalized, '/') ||
                preg_match('#^[a-zA-Z]:/#', $normalized) ||
                str_contains($normalized, '../') ||
                str_ends_with($normalized, '/..') ||
                $normalized === '..'
            ) {
                throw new Exception("Unsafe path traversal entry detected in plugin archive: {$entryName}");
            }

            $entrySize = (int) ($stat['size'] ?? 0);
            if ($entrySize < 0) {
                throw new Exception('Invalid uncompressed entry size in plugin archive.');
            }

            $totalUncompressed += $entrySize;
            if ($totalUncompressed > self::MAX_UNCOMPRESSED_ZIP_BYTES) {
                throw new Exception('Uncompressed plugin archive exceeds the 100MB safety limit.');
            }
        }
    }

    /**
     * Activate a plugin.
     */
    public function activate(Plugin $plugin): void
    {
        if ($plugin->is_active) {
            return;
        }

        $manifestPath = $this->pluginPath.'/'.$plugin->slug.'/plugin.json';
        if (! File::exists($manifestPath)) {
            throw new Exception('Plugin files not found.');
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        // Validate dependencies (requires php, cms) - PRD Section 10
        if (isset($manifest['requires'])) {
            $this->validateDependencies($manifest['requires'], $plugin->name);
        }

        // Register Provider temporarily to run migrations
        // Note: In a real request, we might need to register it in the current lifecycle
        // to run migrations if they are loaded by the provider's boot method.
        // However, usually migrations are in database/migrations and we can run them directly if we know the path.
        // But standard Laravel plugins load migrations in boot().
        // For now, let's assume we can just run the migrations if we know the path.

        $migrationPath = $this->pluginPath.'/'.$plugin->slug.'/database/migrations';
        if (File::exists($migrationPath)) {
            Artisan::call('migrate', [
                '--path' => "plugins/{$plugin->slug}/database/migrations",
                '--force' => true,
            ]);
        }

        // Sync Permissions
        if (isset($manifest['permissions'])) {
            $this->permissionRegistry->syncFromPlugin($plugin, $manifest['permissions']);
        }

        $plugin->update([
            'is_active' => true,
            'activated_at' => now(),
        ]);

        // Show permissions
        $this->permissionRegistry->showByPlugin($plugin->slug);
    }

    /**
     * Validate plugin dependencies.
     *
     * @param  array  $requires  The requires configuration from plugin.json
     * @param  string  $pluginName  Plugin name for error messages
     *
     * @throws Exception If any dependency is not met
     */
    protected function validateDependencies(array $requires, string $pluginName): void
    {
        // Check PHP version requirement
        if (isset($requires['php'])) {
            $requiredPhp = $requires['php'];
            $currentPhp = PHP_VERSION;

            if (! $this->versionSatisfies($currentPhp, $requiredPhp)) {
                throw new Exception(
                    "Plugin '{$pluginName}' requires PHP {$requiredPhp}, but current version is {$currentPhp}."
                );
            }
        }

        // Check CMS version requirement
        if (isset($requires['cms'])) {
            $requiredCms = $requires['cms'];
            $currentCms = config('cms.version', '1.0.0');

            if (! $this->versionSatisfies($currentCms, $requiredCms)) {
                throw new Exception(
                    "Plugin '{$pluginName}' requires CMS {$requiredCms}, but current version is {$currentCms}."
                );
            }
        }

        // Check plugin dependencies
        if (isset($requires['plugins']) && is_array($requires['plugins'])) {
            foreach ($requires['plugins'] as $requiredPlugin) {
                $dependency = Plugin::where('slug', $requiredPlugin)->where('is_active', true)->first();
                if (! $dependency) {
                    throw new Exception(
                        "Plugin '{$pluginName}' requires plugin '{$requiredPlugin}' to be active."
                    );
                }
            }
        }
    }

    /**
     * Check if a version satisfies a version constraint.
     *
     * Supports: >=X.Y.Z, >X.Y.Z, <=X.Y.Z, <X.Y.Z, X.Y.Z (exact), ^X.Y.Z (compatible)
     */
    protected function versionSatisfies(string $current, string $constraint): bool
    {
        // Remove any leading 'v' from versions
        $current = ltrim($current, 'v');
        $constraint = trim($constraint);

        // Handle comparison operators
        if (preg_match('/^(>=|>|<=|<|\^)?(.+)$/', $constraint, $matches)) {
            $operator = $matches[1] ?: '>=';
            $version = ltrim($matches[2], 'v');

            switch ($operator) {
                case '>=':
                    return version_compare($current, $version, '>=');
                case '>':
                    return version_compare($current, $version, '>');
                case '<=':
                    return version_compare($current, $version, '<=');
                case '<':
                    return version_compare($current, $version, '<');
                case '^':
                    // ^X.Y.Z means >=X.Y.Z and <(X+1).0.0
                    $parts = explode('.', $version);
                    $major = (int) ($parts[0] ?? 0);
                    $nextMajor = ($major + 1).'.0.0';

                    return version_compare($current, $version, '>=')
                        && version_compare($current, $nextMajor, '<');
                default:
                    return version_compare($current, $version, '>=');
            }
        }

        // Exact match fallback
        return version_compare($current, $constraint, '>=');
    }

    /**
     * Deactivate a plugin.
     *
     * @throws PluginDependencyException When other active plugins depend on this one.
     */
    public function deactivate(Plugin $plugin): void
    {
        if (! $plugin->is_active) {
            return;
        }

        $this->validateReverseDependencies($plugin);

        $plugin->update(['is_active' => false]);

        // Hide permissions
        $this->permissionRegistry->hideByPlugin($plugin->slug);
    }

    /**
     * Find all active plugins that declare a dependency on the given plugin.
     *
     * Scans every other active plugin's plugin.json for requires.plugins entries.
     *
     * @return array<int, array{slug: string, name: string}>
     */
    public function getDependentPlugins(Plugin $plugin): array
    {
        $dependents = [];
        $allActive = Plugin::where('is_active', true)
            ->where('id', '!=', $plugin->id)
            ->get();

        foreach ($allActive as $active) {
            $manifestPath = $this->pluginPath.'/'.$active->slug.'/plugin.json';
            if (! File::exists($manifestPath)) {
                continue;
            }

            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (! isset($manifest['requires']['plugins']) || ! is_array($manifest['requires']['plugins'])) {
                continue;
            }

            if (in_array($plugin->slug, $manifest['requires']['plugins'], true)) {
                $dependents[] = [
                    'slug' => $active->slug,
                    'name' => $active->name,
                ];
            }
        }

        return $dependents;
    }

    /**
     * Throw if any active plugins depend on the given plugin.
     *
     * @throws PluginDependencyException
     */
    public function validateReverseDependencies(Plugin $plugin): void
    {
        $dependents = $this->getDependentPlugins($plugin);

        if (! empty($dependents)) {
            $names = array_column($dependents, 'name');
            throw new PluginDependencyException($plugin->name, $names);
        }
    }

    /**
     * Uninstall a plugin.
     *
     * @param  Plugin  $plugin  The plugin to uninstall
     * @param  bool  $deleteData  If true, delete all plugin data and permissions. If false, keep permissions (hidden).
     */
    public function uninstall(Plugin $plugin, bool $deleteData = false): void
    {
        $slug = (string) $plugin->slug;
        if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
            throw new Exception("Refusing to uninstall plugin with invalid slug '{$slug}'.");
        }

        $realPluginRoot = realpath($this->pluginPath);
        if ($realPluginRoot === false) {
            throw new Exception('Plugins root directory could not be resolved.');
        }

        // Deactivate first if active
        if ($plugin->is_active) {
            $this->deactivate($plugin);
        }

        // Rollback migrations if data is being deleted
        if ($deleteData) {
            $migrationPath = $realPluginRoot.DIRECTORY_SEPARATOR.$slug.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'migrations';
            if (File::exists($migrationPath)) {
                try {
                    Artisan::call('migrate:rollback', [
                        '--path' => "plugins/{$slug}/database/migrations",
                        '--force' => true,
                    ]);
                } catch (Exception $e) {
                    // Log error but continue uninstall
                    Log::error("Failed to rollback migrations for plugin {$slug}: ".$e->getMessage());
                }
            }

            // Delete all plugin permissions
            $this->permissionRegistry->deleteByPlugin($slug, true);
        }
        // If not deleting data, permissions remain hidden (is_active = false)

        // Delete files safely inside plugins root AFTER rollback
        $path = $realPluginRoot.DIRECTORY_SEPARATOR.$slug;
        if (File::exists($path)) {
            $realTarget = realpath($path);
            if (
                $realTarget === false ||
                $realTarget === $realPluginRoot ||
                ! str_starts_with($realTarget.DIRECTORY_SEPARATOR, $realPluginRoot.DIRECTORY_SEPARATOR)
            ) {
                throw new Exception('Refusing to delete directory outside plugins root.');
            }
            File::deleteDirectory($realTarget);
        }

        // Delete DB record
        $plugin->delete();
    }
}
