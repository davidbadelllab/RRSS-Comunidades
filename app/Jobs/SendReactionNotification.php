<?php

namespace App\Jobs;

use App\Models\NewsReaction;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReactionNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $reaction;

    public function __construct(NewsReaction $reaction)
    {
        $this->reaction = $reaction;
    }

    public function handle()
    {
        try {
            // Obtener la noticia relacionada con la reacción
            $news = $this->reaction->news;

            // Obtener usuarios que deben recibir la notificación
            $users = User::query()
                ->where(function ($query) use ($news) {
                    $query->whereHas('roles', function ($q) {
                        $q->where('slug', 'admin');
                    })
                    ->orWhereHas('communities', function ($q) use ($news) {
                        $q->where('communities.id', $news->community_id);
                    });
                })
                ->where('id', '!=', $this->reaction->user_id) // Excluir al autor de la reacción
                ->where('id', '!=', $news->user_id) // Excluir al autor de la noticia
                ->get();

            // Crear notificación para cada usuario
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'community_id' => $news->community_id,
                    'type' => 'reaction',
                    'notifiable_id' => $this->reaction->id,
                    'notifiable_type' => NewsReaction::class,
                    'data' => [
                        'news_title' => $news->title,
                        'reaction_type' => $this->reaction->type,
                        'author' => $this->reaction->user->name,
                        'news_author' => $news->user->name
                    ]
                ]);
            }

            // Notificación especial para el autor de la noticia
            if ($news->user_id != $this->reaction->user_id) {
                Notification::create([
                    'user_id' => $news->user_id,
                    'community_id' => $news->community_id,
                    'type' => 'reaction',
                    'notifiable_id' => $this->reaction->id,
                    'notifiable_type' => NewsReaction::class,
                    'data' => [
                        'news_title' => $news->title,
                        'reaction_type' => $this->reaction->type,
                        'author' => $this->reaction->user->name,
                        'is_author' => true
                    ]
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error enviando notificación de reacción: ' . $e->getMessage());
            throw $e;
        }
    }
}
