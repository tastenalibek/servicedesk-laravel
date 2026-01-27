<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'Техническая поддержка',
            'Доступ к системе',
            'Оборудование',
            'Программное обеспечение',
            'Сеть',
            'Другое'
        ];

        return [
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement($categories),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'description' => fake()->paragraph(3),
            'user_id' => User::factory(),
            'assigned_to' => null,
            'status' => 'new',
            'deadline' => fake()->dateTimeBetween('+1 week', '+1 month'),
        ];
    }
}