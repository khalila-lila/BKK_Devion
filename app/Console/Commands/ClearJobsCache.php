<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ClearJobsCache extends Command
{
    protected $signature = 'cache:clear-jobs';
    protected $description = 'Clear cache khusus untuk jobs dan majors';

    public function handle()
    {
        $this->info('Clearing jobs cache...');
        
        // Clear majors cache
        Cache::forget('majors_all');
        $this->info('✓ Majors cache cleared');
        
        // Clear jobs related cache patterns
        $keys = Cache::getStore()->getRedis()->keys('*jobs*');
        foreach ($keys as $key) {
            $cleanKey = str_replace('laravel_database_', '', $key);
            Cache::forget($cleanKey);
            $this->info("✓ Cleared: {$cleanKey}");
        }
        
        // Clear dashboard cache
        $dashboardKeys = Cache::getStore()->getRedis()->keys('*dashboard*');
        foreach ($dashboardKeys as $key) {
            $cleanKey = str_replace('laravel_database_', '', $key);
            Cache::forget($cleanKey);
            $this->info("✓ Cleared: {$cleanKey}");
        }

        $this->info('All jobs cache cleared successfully!');
    }
}
