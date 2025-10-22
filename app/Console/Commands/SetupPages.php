<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupPages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aiesportsmastercup:setup-pages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrations and seeders for the Pages module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up Pages module...');

        $this->info('Running migrations...');
        Artisan::call('migrate');
        $this->info(Artisan::output());

        $this->info('Running Page seeder...');
        Artisan::call('db:seed', ['--class' => 'PageSeeder']);
        $this->info(Artisan::output());

        $this->info('Pages module setup complete!');
        $this->info('You can now access Pages management from the admin panel.');
    }
}