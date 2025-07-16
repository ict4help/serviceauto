<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class CleanupUpdates extends Command
{
    protected $signature = 'run:updatecleanup';
    protected $description = 'Delete update backups and logs older than 30 days';

    public function handle()
    {
        $backupPath = storage_path('app/updates');
        $logFile = storage_path('logs/update.log');
        $now = Carbon::now();

        // Cleanup backups older than 30 days
        $files = File::files($backupPath);
        foreach ($files as $file) {
            if ($now->diffInDays($file->getCTime()) > 30) {
                File::delete($file);
                $this->info("Deleted backup: " . $file->getFilename());
            }
        }

        // Cleanup log file if older than 30 days
        if (File::exists($logFile)) {
            $lastModified = Carbon::createFromTimestamp(File::lastModified($logFile));
            if ($now->diffInDays($lastModified) > 30) {
                File::delete($logFile);
                $this->info('Deleted update.log (older than 30 days)');
            }
        }

        $this->info('Update cleanup completed.');
    }
}
