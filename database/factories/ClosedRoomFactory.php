<?php

namespace Database\Factories;

use App\Enums\Room;
use App\Models\ClosedRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClosedRoomFactory extends Factory
{
    protected $model = ClosedRoom::class;

    public function definition(): array
    {
        return [
            'room' => fake()->randomElement(Room::values()),
            'reason' => fake()->sentence(),
        ];
    }
}