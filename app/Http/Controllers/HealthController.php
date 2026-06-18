<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * Endpoint health check untuk verifikasi deployment CI/CD.
     * Dipanggil otomatis oleh pipeline GitHub Actions setelah
     * proses deployment selesai dieksekusi.
     */
    public function check(): JsonResponse
    {
        return response()->json([
            'status'    => 'healthy',
            'framework' => 'Laravel',
            'version'   => app()->version(),
            'php'       => PHP_VERSION,
            'env'       => app()->environment(),
            'uptime'    => $this->getUptime(),
            'timestamp' => now()->toISOString(),
            'note'      => 'Berjalan di Laravel 12 + PHP 8.3',
        ], 200);
    }

    private function getUptime(): string
    {
        $uptime = shell_exec('cat /proc/uptime 2>/dev/null');
        if ($uptime) {
            $seconds = (int) explode(' ', $uptime)[0];
            $hours   = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            return "{$hours}j {$minutes}m";
        }
        return 'N/A';
    }
}
