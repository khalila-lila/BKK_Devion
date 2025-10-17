<?php

namespace App\Helpers;

class PerformanceHelper
{
    public static function startTimer()
    {
        return microtime(true);
    }
    
    public static function endTimer($startTime, $message = '')
    {
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2); // Convert to milliseconds
        
        // Simple log ke file
        $logMessage = date('Y-m-d H:i:s') . " - {$message}: {$executionTime}ms" . PHP_EOL;
        file_put_contents(storage_path('logs/performance.log'), $logMessage, FILE_APPEND);
        
        return $executionTime;
    }
    
    public static function checkMemory()
    {
        return round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB';
    }
}
