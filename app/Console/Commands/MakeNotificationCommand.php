<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:create {name : The name of the notification}';

    /**
     * The console description of the console command.
     *
     * @var string
     */
    protected $description = 'Create a new notification with database and Firebase classes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $studlyName = Str::studly($name);
        
        // Create directory if it doesn't exist
        $directory = app_path("Notifications/{$studlyName}");
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
            $this->info("Created directory: {$directory}");
        }else{
            $this->error("Directory already exists: {$directory}");
            return;
        }

        // Create Trait
        $this->createNotificationTrait($studlyName);
        
        // Create Database Notification
        $this->createDatabaseNotification($studlyName);
        
        // Create Firebase Notification
        $this->createFirebaseNotification($studlyName);

        $this->info("Notification classes created successfully!");
    }

    /**
     * Create the database notification class
     */
    protected function createDatabaseNotification(string $name): void
    {
        $stub = $this->getStubContent('notification.database.stub');
        $content = str_replace(
            ['{{className}}', '{{namespace}}', '{{type}}', '{{traitName}}'],
            ["{$name}DatabaseNotification", $name, $this->convertToSnakeCase($name), "{$name}Trait"],
            $stub
        );

        $path = app_path("Notifications/{$name}/{$name}DatabaseNotification.php");
        File::put($path, $content);
        $this->info("Created: {$path}");
    }

    /**
     * Create the Firebase notification class
     */
    protected function createFirebaseNotification(string $name): void
    {
        $stub = $this->getStubContent('notification.firebase.stub');
        $content = str_replace(
            ['{{className}}', '{{namespace}}', '{{type}}', '{{traitName}}'],
            ["{$name}FirebaseNotification", $name, $this->convertToSnakeCase($name), "{$name}Trait"],
            $stub
        );

        $path = app_path("Notifications/{$name}/{$name}FirebaseNotification.php");
        File::put($path, $content);
        $this->info("Created: {$path}");
    }

    /**
     * Create the notification trait
     */
    protected function createNotificationTrait(string $name): void
    {
        $stub = $this->getStubContent('notification.trait.stub');
        $content = str_replace(
            ['{{className}}', '{{namespace}}', '{{type}}'],
            ["{$name}Trait", $name, $this->convertToSnakeCase($name)],
            $stub
        );

        $path = app_path("Notifications/{$name}/{$name}Trait.php");
        File::put($path, $content);
        $this->info("Created: {$path}");
    }

    /**
     * Get stub content from file
     */
    protected function getStubContent(string $stubName): string
    {
        $stubPath = __DIR__ . "/stubs/{$stubName}";
        
        if (!File::exists($stubPath)) {
            throw new \InvalidArgumentException("Stub file not found: {$stubPath}");
        }
        
        return File::get($stubPath);
    }

    /**
     * Convert StudlyCase to snake_case
     */
    protected function convertToSnakeCase(string $input): string
    {
        return Str::snake($input);
    }
}
