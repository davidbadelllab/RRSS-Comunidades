<?php

namespace App\Jobs;

use App\Models\News;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNewsNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $news;

    public function __construct(News $news)
    {
        $this->news = $news;
    }

    public function handle()
    {
        try {
            // Cargar las relaciones necesarias
            $this->news->load(['author', 'community']);

            if (!$this->news->community) {
                Log::error('No se pudo encontrar la comunidad para la noticia', [
                    'news_id' => $this->news->id,
                    'community_id' => $this->news->community_id
                ]);
                return;
            }

            // Obtener usuarios que deben recibir la notificación
            $users = User::query()
                ->where(function ($query) {
                    $query->whereHas('roles', function ($q) {
                        $q->where('slug', 'admin');
                    })
                    ->orWhereHas('communities', function ($q) {
                        $q->where('communities.id', $this->news->community_id);
                    });
                })
                ->where('id', '!=', $this->news->user_id) // Excluir al autor
                ->get();

            // Crear notificación para cada usuario
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'community_id' => $this->news->community_id,
                    'type' => 'news',
                    'notifiable_id' => $this->news->id,
                    'notifiable_type' => News::class,
                    'data' => [
                        'title' => $this->news->title,
                        'author' => $this->news->author->name ?? 'Usuario desconocido',
                        'community' => $this->news->community->name,
                    ]
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error al enviar notificaciones de noticia:', [
                'news_id' => $this->news->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
