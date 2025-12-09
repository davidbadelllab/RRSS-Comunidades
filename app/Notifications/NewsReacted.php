<?php

namespace App\Notifications;

use App\Models\NewsReaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class NewsReacted extends Notification implements ShouldQueue
{
    use Queueable;

    public $reaction;

    public function __construct(NewsReaction $reaction)
    {
        $this->reaction = $reaction;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        try {
            return (new MailMessage)
                ->subject('Nueva reacción a una noticia')
                ->greeting('¡Hola ' . $notifiable->name . '!')
                ->line('Hay una nueva reacción a una noticia en la comunidad ' . $this->reaction->news->community->name)
                ->line('Noticia: ' . $this->reaction->news->title)
                ->line('Reacción: ' . $this->reaction->emoji_type)
                ->action('Ver noticia', route('communities.news.show', [
                    'community' => $this->reaction->news->community_id,
                    'news' => $this->reaction->news->id
                ]))
                ->line('¡Gracias por usar nuestra aplicación!');
        } catch (\Exception $e) {
            Log::error('Error al enviar notificación por correo: ' . $e->getMessage());
            throw $e;
        }
    }

    public function toArray(object $notifiable): array
    {
        try {
            return [
                'type' => 'news_reacted',
                'news_id' => $this->reaction->news_id,
                'news_title' => $this->reaction->news->title,
                'community_id' => $this->reaction->news->community_id,
                'community_name' => $this->reaction->news->community->name,
                'reactor_name' => $this->reaction->user->name,
                'emoji_type' => $this->reaction->emoji_type,
                'link' => route('communities.news.show', [
                    'community' => $this->reaction->news->community_id,
                    'news' => $this->reaction->news->id
                ]),
                'created_at' => now()->toDateTimeString(),
            ];
        } catch (\Exception $e) {
            Log::error('Error al generar notificación: ' . $e->getMessage());
            return [
                'error' => true,
                'message' => 'Error al generar notificación'
            ];
        }
    }
}
