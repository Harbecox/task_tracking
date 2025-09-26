<?php

namespace Database\Factories;

use App\Enums\UserPositionEnum;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class TaskNotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_id' => Task::query()->inRandomOrder()->first()->id,
            'user_id' => User::query()->where("position",UserPositionEnum::MANAGER)->inRandomOrder()->first()->id,
            'message' => fake()->realText(),
        ];
    }
}
