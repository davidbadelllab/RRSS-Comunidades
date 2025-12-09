<?php

use App\Models\User;
use App\Models\Community;
use App\Models\News;

test('usuario puede ver lista de noticias', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);
    
    News::factory()->count(3)->create([
        'community_id' => $community->id,
        'is_published' => true,
    ]);

    $response = $this->actingAs($user)
        ->get(route('news.index'));

    $response->assertStatus(200);
});

test('usuario puede crear noticia en su comunidad', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create(['owner_id' => $user->id]);
    $community->members()->attach($user, ['is_admin' => true]);

    $response = $this->actingAs($user)
        ->post(route('news.store'), [
            'title' => 'Test News',
            'content' => 'Este es el contenido de prueba',
            'community_id' => $community->id,
            'is_published' => true,
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('news', ['title' => 'Test News']);
});

test('usuario puede ver noticias de todas las comunidades', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('news.all'));

    $response->assertStatus(200);
});

test('usuario puede reaccionar a una noticia', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);
    
    $news = News::factory()->create([
        'community_id' => $community->id,
        'is_published' => true,
    ]);

    $response = $this->actingAs($user)
        ->post(route('news.toggle-like', $news));

    $response->assertStatus(200);
});
