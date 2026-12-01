<?php

namespace App\Models;

use App\Enums\Room;
use Database\Factories\ClosedRoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['room', 'reason'])]
class ClosedRoom extends Model
{
    /** @use HasFactory<ClosedRoomFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'room' => Room::class,
        ];
    }
}