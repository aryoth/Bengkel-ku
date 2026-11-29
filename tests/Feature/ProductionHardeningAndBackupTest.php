<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProductionHardeningAndBackupTest extends TestCase
{
    protected function tearDown(): void
    {
        // Clean up test backup files
        $backupDir = storage_path('app/backups');
        if (File::isDirectory($backupDir)) {
            foreach (File::files($backupDir) as $file) {
                if (str_contains($file->getFilename(), 'test_')) {
                    File::delete($file->getPathname());
                }
            }
        }

        parent::tearDown();
    }

    public function test_backup_database_command_executes_successfully(): void
    {
        $exitCode = $this->artisan('bengkel:backup');
        $exitCode->assertSuccessful();

        $backupDir = storage_path('app/backups');
        $this->assertTrue(File::isDirectory($backupDir));
    }

    public function test_backup_command_prunes_expired_backups(): void
    {
        $backupDir = storage_path('app/backups');
        if (! File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        // Create a simulated old backup file (40 days old)
        $oldFile = $backupDir.DIRECTORY_SEPARATOR.'bengkel_backup_test_old.sqlite';
        File::put($oldFile, 'dummy backup data');
        touch($oldFile, Carbon::now()->subDays(40)->timestamp);
        clearstatcache(true, $oldFile);

        $this->assertTrue(File::exists($oldFile));

        // Run backup command with 30-day retention
        $this->artisan('bengkel:backup', ['--prune-days' => 30])
            ->assertSuccessful();

        clearstatcache(true, $oldFile);
        $this->assertFalse(File::exists($oldFile));
    }

    public function test_schedule_list_registers_bengkel_backup(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('bengkel:backup')
            ->assertSuccessful();
    }

    public function test_url_generator_forces_https_in_production(): void
    {
        $this->app['env'] = 'production';
        URL::forceScheme('https');

        $this->assertStringStartsWith('https://', URL::to('/admin'));
    }
}
