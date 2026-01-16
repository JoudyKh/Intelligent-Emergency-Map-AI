<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class MakeServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $serviceName = $this->argument('name');

        $path = 'App/Services/' . $serviceName;

        $path = str_replace('\\' , '/' , $path);
        $path = str_replace('//' , '/' , $path);

        Artisan::call('make:class ' . $path);

        $this->info(Artisan::output());
    }
}
