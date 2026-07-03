<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * @param string $type  booking_confirmation | welcome | farewell | receipt
     * @param array  $data  payload passed to the Python script as JSON
     */
    public static function send(string $type, array $data): void
    {
        $scriptPath = base_path('python/send_email.py');
        $python     = env('PYTHON_BIN', 'python');
        $payload    = escapeshellarg(json_encode(array_merge(['type' => $type], $data)));

        $command = "{$python} {$scriptPath} {$payload} 2>&1";

        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            Log::error("EmailService: Python script failed for type [{$type}]", [
                'exit_code' => $exitCode,
                'output'    => implode("\n", $output),
            ]);
        }
    }
}
