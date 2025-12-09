<?php

use App\Models\User;
use App\Models\Community;

test('usuario puede ver lista de comunidades', function () {
    $user = User::factory()->create();
    Community::factory()->count(3)->create();

    $response = $this->actingAs($user)
        ->get(route('communities.index'));

    $response->assertStatus(200);
});

test('usuario puede crear una comunidad', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('communities.store'), [
            'name' => 'Mi Comunidad de Test',
            'description' => 'Descripción de la comunidad',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('communities', ['name' => 'Mi Comunidad de Test']);
});

test('usuario puede unirse a una comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('communities.join', $community));

    $response->assertRedirect();
    expect($community->members->contains($user))->toBeTrue();
});

test('usuario puede salir de una comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);

    $response = $this->actingAs($user)
        ->post(route('communities.leave', $community));

    $response->assertRedirect();
    $community->refresh();
    expect($community->members->contains($user))->toBeFalse();
});

test('propietario puede ver detalles de su comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create(['owner_id' => $user->id]);

    $response = $this->actingAs($user)
        ->get(route('communities.show', $community));

    $response->assertStatus(200);
});

test('propietario puede editar su comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create(['owner_id' => $user->id]);

    $response = $this->actingAs($user)
        ->put(route('communities.update', $community), [
            'name' => 'Nombre Actualizado',
            'description' => 'Nueva descripción',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('communities', ['name' => 'Nombre Actualizado']);
});
