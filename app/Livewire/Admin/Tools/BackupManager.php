<?php

namespace App\Livewire\Admin\Tools;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class BackupManager extends Component
{
    public bool $isGenerating = false;

    public function mount(): void
    {
        $this->authorizeSuperAdmin();
    }

    protected function authorizeSuperAdmin(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);
    }

    protected function getBackupDiskName(): string
    {
        $disks = config('backup.backup.destination.disks', ['local']);

        return is_array($disks) && ! empty($disks[0]) ? (string) $disks[0] : 'local';
    }

    protected function getBackupName(): string
    {
        return trim((string) config('backup.backup.name', config('app.name', 'laravel-backup')), '/\\');
    }

    /**
     * Candidate backup directories: primary configured disk root first,
     * with legacy storage/app/{name} fallback for older archives.
     *
     * @return list<string>
     */
    protected function getBackupDirs(): array
    {
        $name = $this->getBackupName();
        $diskPath = Storage::disk($this->getBackupDiskName())->path($name);
        $legacyPath = storage_path('app/'.$name);

        $dirs = [$diskPath];
        if (realpath($diskPath) !== realpath($legacyPath) && $diskPath !== $legacyPath) {
            $dirs[] = $legacyPath;
        }

        return $dirs;
    }

    protected function resolveBackupFilePath(string $filename): ?string
    {
        $safeName = basename($filename);
        if ($safeName === '' || $safeName !== $filename || ! str_ends_with(strtolower($safeName), '.zip')) {
            return null;
        }

        foreach ($this->getBackupDirs() as $dir) {
            $candidate = rtrim($dir, '/\\').DIRECTORY_SEPARATOR.$safeName;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    public function createBackup()
    {
        $this->authorizeSuperAdmin();

        $this->isGenerating = true;
        Artisan::call('backup:run');
        $this->isGenerating = false;

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'New system backup created successfully!',
        ]);
    }

    public function downloadBackup(string $filename)
    {
        $this->authorizeSuperAdmin();

        $filePath = $this->resolveBackupFilePath($filename);
        if (! $filePath) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Backup file not found.']);

            return null;
        }

        return response()->download($filePath);
    }

    public function deleteBackup(string $filename)
    {
        $this->authorizeSuperAdmin();

        $filePath = $this->resolveBackupFilePath($filename);
        if ($filePath && is_file($filePath)) {
            unlink($filePath);
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Backup deleted.']);
        }
    }

    public function render()
    {
        $this->authorizeSuperAdmin();

        $backups = [];
        $seen = [];

        foreach ($this->getBackupDirs() as $backupDir) {
            if (! is_dir($backupDir)) {
                continue;
            }

            $files = glob(rtrim($backupDir, '/\\').'/*.zip') ?: [];
            foreach ($files as $file) {
                $base = basename($file);
                if (isset($seen[$base])) {
                    continue;
                }
                $seen[$base] = true;

                $backups[] = [
                    'filename' => $base,
                    'size' => round(filesize($file) / (1024 * 1024), 2).' MB',
                    'created_at' => date('M d, Y @ H:i:s', filemtime($file)),
                    'timestamp' => filemtime($file),
                ];
            }
        }

        usort($backups, fn ($a, $b) => $b['timestamp'] <=> $a['timestamp']);

        return view('livewire.admin.tools.backup-manager', [
            'backups' => $backups,
        ])->layout('layouts.admin', [
            'title' => 'System Backup Manager',
            'pageTitle' => 'System Backups',
            'pageSubtitle' => 'Generate, download, and manage system snapshots (database and uploads)',
        ]);
    }
}
