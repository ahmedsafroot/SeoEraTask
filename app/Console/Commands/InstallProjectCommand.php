<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InstallProjectCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:seoara';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the project by running migrations and seeding the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting project installation...');

        // Run migrations
        $this->info('Running migrations...');
        try {
            Artisan::call('migrate', ['--force' => true]);
            $this->info(Artisan::output());
        } catch (\Exception $e) {
            $this->error('Migration failed: ' . $e->getMessage());
            return;
        }

        // Run database seeder
        $this->info('Running database seeder...');
        try {
            Artisan::call('db:seed', ['--force' => true]);
            $this->info(Artisan::output());
        } catch (\Exception $e) {
            $this->error('Seeding failed: ' . $e->getMessage());
            return;
        }

        $this->info('Project installation completed successfully!');
    }
}
