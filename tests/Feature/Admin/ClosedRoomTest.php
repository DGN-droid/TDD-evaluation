<?php

use App\Enums\Room;
use App\Models\ClosedRoom;
use App\Models\Course;
use App\Models\Group;
use App\Models\User;

test('un administrateur peut fermer une salle avec un motif', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.rooms.store'), [
            'room' => Room::AmphiA->value,
            'reason' => 'Travaux',
        ])
        ->assertRedirect(route('admin.rooms.index'));

    $this->assertDatabaseHas('closed_rooms', [
        'room' => Room::AmphiA->value,
        'reason' => 'Travaux',
    ]);
});

test('un administrateur peut voir la liste des salles fermées', function () {
    $admin = User::factory()->admin()->create();

    ClosedRoom::factory()->create([
        'room' => Room::AmphiA->value,
        'reason' => 'Panne électrique',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertSee(Room::AmphiA->value)
        ->assertSee('Panne électrique');
});

test('un administrateur peut rouvrir une salle fermée', function () {
    $admin = User::factory()->admin()->create();

    $closedRoom = ClosedRoom::factory()->create([
        'room' => Room::AmphiA->value,
        'reason' => 'Travaux',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.rooms.destroy', $closedRoom))
        ->assertRedirect(route('admin.rooms.index'));

    $this->assertDatabaseMissing('closed_rooms', [
        'id' => $closedRoom->id,
    ]);
});

test('un professeur ne peut pas fermer une salle', function () {
    $professor = User::factory()->professor()->create();

    $this->actingAs($professor)
        ->post(route('admin.rooms.store'), [
            'room' => Room::AmphiA->value,
            'reason' => 'Travaux',
        ])
        ->assertForbidden();
});

test('un étudiant ne peut pas fermer une salle', function () {
    $student = User::factory()->student()->create();

    $this->actingAs($student)
        ->post(route('admin.rooms.store'), [
            'room' => Room::AmphiA->value,
            'reason' => 'Travaux',
        ])
        ->assertForbidden();
});

test('un professeur ne peut pas rouvrir une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $closedRoom = ClosedRoom::factory()->create();

    $this->actingAs($professor)
        ->delete(route('admin.rooms.destroy', $closedRoom))
        ->assertForbidden();
});

test('un étudiant ne peut pas rouvrir une salle fermée', function () {
    $student = User::factory()->student()->create();
    $closedRoom = ClosedRoom::factory()->create();

    $this->actingAs($student)
        ->delete(route('admin.rooms.destroy', $closedRoom))
        ->assertForbidden();
});

test('un professeur ne peut pas programmer un cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    ClosedRoom::factory()->create([
        'room' => Room::AmphiA->value,
    ]);

    $this->actingAs($professor)
        ->post(route('courses.store'), [
            'title' => 'Algorithmique',
            'room' => Room::AmphiA->value,
            'day_of_week' => 1,
            'starts_at' => '08:00',
            'ends_at' => '10:00',
            'group_id' => $group->id,
        ])
        ->assertSessionHasErrors('room');

    expect(Course::count())->toBe(0);
});

test('un professeur ne peut pas déplacer un cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    $course = Course::factory()
        ->for($professor, 'professor')
        ->for($group)
        ->create([
            'room' => Room::AmphiB->value,
        ]);

    ClosedRoom::factory()->create([
        'room' => Room::AmphiA->value,
    ]);

    $this->actingAs($professor)
        ->put(route('courses.update', $course), [
            'title' => $course->title,
            'room' => Room::AmphiA->value,
            'day_of_week' => $course->day_of_week->value,
            'starts_at' => '08:00',
            'ends_at' => '10:00',
            'group_id' => $group->id,
        ])
        ->assertSessionHasErrors('room');

    expect($course->refresh()->room)->toBe(Room::AmphiB->value);
});

test('un administrateur doit fournir un motif pour fermer une salle', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.rooms.store'), [
            'room' => Room::AmphiA->value,
            'reason' => '',
        ])
        ->assertSessionHasErrors('reason');

    $this->assertDatabaseCount('closed_rooms', 0);
});
