<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BackupDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bengkel:backup {--prune-days=30 : Number of days to retain backups}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup SQLite database to storage/app/backups with automated retention pruning';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting Bengkel-Ku automated database backup...');

        $backupDir = storage_path('app/backups');
        if (! File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = Carbon::now()->format('Y-m-d_His');
        $driver = config('database.default');

        if ($driver === 'sqlite') {
            $databasePath = config('database.connections.sqlite.database');

            // Handle in-memory database during tests
            if ($databasePath === ':memory:') {
                $this->warn('In-memory database detected. Skipping physical file snapshot.');
            } elseif (! File::exists($databasePath)) {
                $this->error("Database file not found at: {$databasePath}");

                return self::FAILURE;
            } else {
                $targetFile = $backupDir.DIRECTORY_SEPARATOR."bengkel_backup_{$timestamp}.sqlite";

                try {
                    // SQLite VACUUM INTO produces an atomic, consistent, defragmented snapshot
                    $escapedTarget = str_replace("'", "''", $targetFile);
                    DB::statement("VACUUM INTO '{$escapedTarget}'");
                    $this->info("Database snapshot created via VACUUM INTO: {$targetFile}");
                } catch (\Throwable $e) {
                    // Fallback to safe file copy if VACUUM INTO is not supported by driver
                    File::copy($databasePath, $targetFile);
                    $this->info("Database snapshot created via file copy: {$targetFile}");
                }

                $sizeKb = round(File::size($targetFile) / 1024, 2);
                $this->info("Backup size: {$sizeKb} KB");
                Log::info("Bengkel-Ku Database Backup created successfully: {$targetFile} ({$sizeKb} KB)");
            }
        } else {
            $this->warn("Current database driver is '{$driver}'. Automated file backup is optimized for SQLite. For MySQL, configure mysqldump.");
        }

        // Retention policy pruning (default 30 days)
        $pruneDays = (int) $this->option('prune-days');
        $expiryDate = Carbon::now()->subDays($pruneDays);
        $deletedCount = 0;

        clearstatcache();
        foreach (File::files($backupDir) as $file) {
            clearstatcache(true, $file->getPathname());
            $lastModified = Carbon::createFromTimestamp(File::lastModified($file->getPathname()));
            if ($lastModified->lt($expiryDate)) {
                File::delete($file->getPathname());
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            $this->info("Pruned {$deletedCount} old backup(s) older than {$pruneDays} days.");
        }

        $this->info('Database backup completed successfully!');

        return self::SUCCESS;
    }
}
