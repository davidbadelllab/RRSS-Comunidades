<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendCommentNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function handle()
    {
        // Obtener la noticia relacionada con el comentario
        $news = $this->comment->news;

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
            ->where('id', '!=', $this->comment->user_id) // Excluir al autor del comentario
            ->get();

        // Extraer menciones del contenido del comentario
        preg_match_all('/@(\w+)/', $this->comment->content, $mentions);
        $mentionedUsernames = $mentions[1];
        $mentionedUsers = [];

        if (!empty($mentionedUsernames)) {
            $mentionedUsers = User::whereIn('username', $mentionedUsernames)->pluck('id')->toArray();
        }

        // Crear notificación para cada usuario
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'community_id' => $news->community_id,
                'type' => 'comment',
                'notifiable_id' => $this->comment->id,
                'notifiable_type' => Comment::class,
                'data' => [
                    'news_title' => $news->title,
                    'comment_content' => $this->comment->content,
                    'author' => $this->comment->user->name,
                    'mentioned_users' => $mentionedUsers,
                    'is_mentioned' => in_array($user->id, $mentionedUsers)
                ]
            ]);
        }

        // Notificar a usuarios mencionados que no estén en la comunidad
        if (!empty($mentionedUsers)) {
            $externalMentionedUsers = User::whereIn('id', $mentionedUsers)
                ->whereNotIn('id', $users->pluck('id'))
                ->get();

            foreach ($externalMentionedUsers as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'community_id' => $news->community_id,
                    'type' => 'mention',
                    'notifiable_id' => $this->comment->id,
                    'notifiable_type' => Comment::class,
                    'data' => [
                        'news_title' => $news->title,
                        'comment_content' => $this->comment->content,
                        'author' => $this->comment->user->name,
                        'mentioned_users' => $mentionedUsers,
                        'is_mentioned' => true
                    ]
                ]);
            }
        }
    }
}
