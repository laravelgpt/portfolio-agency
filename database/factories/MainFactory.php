<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Main;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Main>
 */
class MainFactory extends Factory
{
    protected $model = Main::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'sub_title' => $this->faker->sentence(5),
            'bc_img' => 'img/hero-bg.jpg',
            'resume' => 'pdf/resume.pdf',
        ];
    }
}