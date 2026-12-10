<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class InspectProject extends Command
{
    protected $signature = 'project:inspect {--output=storage/app/project-map.md}';
    protected $description = 'Export a clean summary of routes, controllers, models, views, and config structure';

    public function handle(): int
    {
        $lines = [];
        $lines[] = "# Laravel Project Snapshot";
        $lines[] = "Generated at: " . now()->toDateTimeString();
        $lines[] = "";

        // 1. Routes
        $lines[] = "## Routes (Non-vendor)";
        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();
            if (str_starts_with($action, 'Illuminate\\') || str_contains($action, 'vendor')) {
                continue;
            }
            $methods = implode('|', array_diff($route->methods(), ['HEAD']));
            $uri = $route->uri();
            $name = $route->getName() ?: '-';
            $lines[] = "- `[{$methods}]` `/{$uri}` -> `{$action}` (name: `{$name}`)";
        }
        $lines[] = "";

        // 2. Models & Migrations
        $lines[] = "## Models";
        $modelsPath = app_path('Models');
        if (File::isDirectory($modelsPath)) {
            foreach (File::allFiles($modelsPath) as $file) {
                $lines[] = "- " . $file->getRelativePathname();
            }
        }
        $lines[] = "";

        $lines[] = "## Migrations";
        $migrationsPath = database_path('migrations');
        if (File::isDirectory($migrationsPath)) {
            foreach (File::files($migrationsPath) as $file) {
                $lines[] = "- " . $file->getFilename();
            }
        }
        $lines[] = "";

        // 3. Controllers & Services/Requests
        $lines[] = "## Controllers";
        $controllersPath = app_path('Http/Controllers');
        if (File::isDirectory($controllersPath)) {
            foreach (File::allFiles($controllersPath) as $file) {
                $lines[] = "- " . $file->getRelativePathname();
            }
        }
        $lines[] = "";

        // 4. Views
        $lines[] = "## Blade Views";
        $viewsPath = resource_path('views');
        if (File::isDirectory($viewsPath)) {
            foreach (File::allFiles($viewsPath) as $file) {
                $lines[] = "- " . $file->getRelativePathname();
            }
        }
        $lines[] = "";

        // 5. Key Config & Env Keys (without secret values)
        $lines[] = "## .env Keys (Names Only)";
        $envPath = base_path('.env');
        if (File::exists($envPath)) {
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                    continue;
                }
                [$key] = explode('=', $trimmed, 2);
                $lines[] = "- " . trim($key);
            }
        }

        $outputPath = base_path($this->option('output'));
        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, implode(PHP_EOL, $lines));

        $this->info("Project snapshot saved to: {$this->option('output')}");
        return self::SUCCESS;
    }
}
