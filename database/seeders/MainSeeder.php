<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Main;

class MainSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        Main::create([
            'title' => 'Welcome to My Portfolio',
            'sub_title' => 'I am a Web Developer',
            'bc_img' => 'img/header-bg.jpg',
            'resume' => 'pdf/resume.pdf'
        ]);
    }
}