<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\News;
use Illuminate\Support\Facades\Log;

class NewsCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public $news;

    /**
     * Create a new notification instance.
     */
    public function __construct(News $news)
    {
        $this->news = $news;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        try {
            return (new MailMessage)
                ->subject('Nueva noticia en ' . $this->news->community->name)
                ->greeting('¡Hola ' . $notifiable->name . '!')
                ->line('Se ha publicado una nueva noticia en la comunidad ' . $this->news->community->name)
                ->line('Título: ' . $this->news->title)
                ->action('Ver noticia', route('communities.news.show', [
                    'community' => $this->news->community_id,
                    'news' => $this->news->id
                ]))
                ->line('Gracias por usar nuestra aplicación!');
        } catch (\Exception $e) {
            Log::error('Error al enviar notificación por correo: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        try {
            return [
                'type' => 'news_created',
                'news_id' => $this->news->id,
                'news_title' => $this->news->title,
                'community_id' => $this->news->community_id,
                'community_name' => $this->news->community->name,
                'author_name' => $this->news->author->name,
                'link' => route('communities.news.show', [
                    'community' => $this->news->community_id,
                    'news' => $this->news->id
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
