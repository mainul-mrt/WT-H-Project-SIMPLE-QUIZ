<?php
namespace App\Core;

class Controller {
    protected function legacy(string $file): void {
        $root = $_ENV['LEGACY_ROOT'] ?? (defined('LEGACY_ROOT') ? LEGACY_ROOT : dirname(__DIR__, 3));
        $full = rtrim($root, '/\\').'/'.ltrim($file, '/\\');
        if (!file_exists($full)) { http_response_code(500); echo "Legacy file missing: ".htmlspecialchars($full); return; }
        $cwd = getcwd();
        chdir(dirname($full));
        require $full;        // ← executes the original file without changing it
        chdir($cwd);
    }
}
