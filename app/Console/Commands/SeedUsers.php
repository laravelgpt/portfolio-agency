<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\UserSeeder;

class SeedUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:seed {--count=32 : Number of users to create}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with users for testing and demonstration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Seeding users...');
        
        $seeder = new UserSeeder();
        $seeder->run();
        
        $this->info('Users seeded successfully!');
        $this->info('');
        $this->info('Available login credentials:');
        $this->info('Admin: admin@portfolio.com / password');
        $this->info('Test: test@example.com / password');
        $this->info('Demo users: [email] / password');
        $this->info('');
        $this->info('You can now test the authentication system!');
    }
}
