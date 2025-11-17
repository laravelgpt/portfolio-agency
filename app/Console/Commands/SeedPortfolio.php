<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\PortfolioSeeder;

class SeedPortfolio extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'portfolio:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the portfolio database with sample data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Seeding portfolio database...');
        
        $seeder = new PortfolioSeeder();
        $seeder->run();
        
        $this->info('Portfolio data seeded successfully!');
        $this->info('You can now view your portfolio at: http://localhost:8000');
    }
}
