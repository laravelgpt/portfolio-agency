<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\UserSeeder;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\TestUserSeeder;

class SeedAll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:all {--fresh : Fresh migration and seed} {--test-users : Include test users}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the entire database with all data for portfolio demonstration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('fresh')) {
            $this->info('Running fresh migration...');
            $this->call('migrate:fresh');
        }

        $this->info('Seeding users...');
        $this->call('users:seed');

        if ($this->option('test-users')) {
            $this->info('Seeding test users...');
            $seeder = new TestUserSeeder();
            $seeder->run();
        }

        $this->info('Seeding portfolio data...');
        $seeder = new PortfolioSeeder();
        $seeder->run();

        $this->info('');
        $this->info('🎉 All data seeded successfully!');
        $this->info('');
        $this->info('📊 Database Summary:');
        $this->info('Users: ' . \App\Models\User::count());
        $this->info('Main Records: ' . \App\Models\Main::count());
        $this->info('Services: ' . \App\Models\Service::count());
        $this->info('Portfolios: ' . \App\Models\Portfolio::count());
        $this->info('About Sections: ' . \App\Models\About::count());
        $this->info('Team Members: ' . \App\Models\Team::count());
        $this->info('Contact Messages: ' . \App\Models\Contact::count());
        $this->info('');
        $this->info('🔑 Login Credentials:');
        $this->info('Admin: admin@portfolio.com / password');
        $this->info('Test: test@example.com / password');
        $this->info('Owner: owner@portfolio.com / password');
        $this->info('Client: client@demo.com / password');
        $this->info('');
        $this->info('🌐 Your portfolio is ready at: http://localhost:8000');
    }
}
