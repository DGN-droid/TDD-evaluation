<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Room;
use App\Http\Controllers\Controller;
use App\Models\ClosedRoom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClosedRoomController extends Controller
{
    /**
     * Affiche les salles fermées et le formulaire de fermeture.
     */
    public function index(): View
    {
        return view('admin.closed-rooms.index', [
            'closedRooms' => ClosedRoom::query()->orderBy('room')->get(),
            'rooms' => Room::values(),
        ]);
    }

    /**
     * Ferme une salle avec un motif.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room' => [
                'required',
                'string',
                Rule::in(Room::values()),
                Rule::unique('closed_rooms', 'room'),
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'room.required' => 'Choisissez une salle.',
            'room.in' => 'Choisissez une salle valide.',
            'room.unique' => 'Cette salle est déjà fermée.',
            'reason.required' => 'Indiquez le motif de fermeture.',
            'reason.max' => 'Le motif ne peut pas dépasser 1000 caractères.',
        ]);

        ClosedRoom::query()->create($validated);

        return to_route('admin.rooms.index')
            ->with('status', 'Salle fermée.');
    }

    /**
     * Rouvre une salle.
     */
    public function destroy(ClosedRoom $closedRoom): RedirectResponse
    {
        $closedRoom->delete();

        return to_route('admin.rooms.index')
            ->with('status', 'Salle rouverte.');
    }
}
