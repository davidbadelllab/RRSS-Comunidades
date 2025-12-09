<?php

use App\Models\User;
use App\Models\Community;
use App\Models\News;
use App\Models\Comment;

test('usuario puede ver comentarios de una noticia', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);
    
    $news = News::factory()->create([
        'community_id' => $community->id,
        'is_published' => true,
    ]);
    
    Comment::factory()->count(3)->create(['news_id' => $news->id]);

    $response = $this->actingAs($user)
        ->get(route('news.comments.index', $news));

    $response->assertStatus(200);
});

test('usuario puede crear un comentario', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);
    
    $news = News::factory()->create([
        'community_id' => $community->id,
        'is_published' => true,
    ]);

    $response = $this->actingAs($user)
        ->post(route('news.comments.store', $news), [
            'content' => 'Este es un comentario de prueba',
        ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('comments', ['content' => 'Este es un comentario de prueba']);
});

test('usuario puede eliminar su propio comentario', function () {
    $user = User::factory()->create();
    $community = Community::factory()->create();
    $community->members()->attach($user);
    
    $news = News::factory()->create([
        'community_id' => $community->id,
        'is_published' => true,
    ]);
    
    $comment = Comment::factory()->create([
        'news_id' => $news->id,
        'user_id' => $user->id,
    ]);

    $response = $this->actingAs($user)
        ->delete(route('news.comments.destroy', [$news, $comment]));

    $response->assertStatus(200);
});
