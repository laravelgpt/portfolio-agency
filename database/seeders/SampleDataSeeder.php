<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Main;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\About;
use App\Models\Team;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main data
        Main::create([
            'title' => 'Welcome to My Portfolio',
            'sub_title' => 'I am a Creative Web Developer',
            'bc_img' => 'assets/img/hero-bg.jpg',
            'resume' => 'pdf/resume.pdf'
        ]);

        // Create services
        Service::create([
            'icon' => 'fas fa-shopping-cart',
            'title' => 'E-Commerce',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minima maxime quam architecto quo inventore harum ex magni, dicta impedit.'
        ]);

        Service::create([
            'icon' => 'fas fa-laptop',
            'title' => 'Responsive Design',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minima maxime quam architecto quo inventore harum ex magni, dicta impedit.'
        ]);

        Service::create([
            'icon' => 'fas fa-lock',
            'title' => 'Web Security',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Minima maxime quam architecto quo inventore harum ex magni, dicta impedit.'
        ]);

        // Create portfolios
        Portfolio::create([
            'title' => 'Threads',
            'sub_title' => 'Illustration',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sunt ut voluptatum eius sapiente, totam reiciendis temporibus qui quibusdam, recusandae sit vero unde, sed, incidunt et ea quo dolore laudantium consectetur!',
            'client' => 'Threads',
            'category' => 'Illustration',
            'big_image' => 'assets/img/portfolio/1.jpg',
            'small_image' => 'assets/img/portfolio/1.jpg'
        ]);

        // Create about
        About::create([
            'title' => 'About Our Story',
            'sub_title' => 'Lorem ipsum dolor sit amet consectetur.',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sunt ut voluptatum eius sapiente, totam reiciendis temporibus qui quibusdam, recusandae sit vero unde, sed, incidunt et ea quo dolore laudantium consectetur!',
            'image' => 'assets/img/about/1.jpg'
        ]);

        // Create team
        Team::create([
            'title' => 'Parveen Anand',
            'sub_title' => 'Lead Designer',
            'image' => 'assets/img/team/1.jpg',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'linkedin' => 'https://linkedin.com'
        ]);
    }
}
