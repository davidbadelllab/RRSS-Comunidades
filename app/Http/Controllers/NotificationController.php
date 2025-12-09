<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class NotificationController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            Log::info('Iniciando solicitud de notificaciones', [
                'user_id' => $user->id
            ]);

            $query = Notification::with(['notifiable', 'community', 'notifiable.author'])
                ->where('user_id', $user->id)
                ->latest();

            $notifications = $query->paginate(20);

            $formattedNotifications = $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'data' => $notification->data,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'read_at' => $notification->read_at,
                    'community_id' => $notification->community_id,
                    'author' => $this->getAuthorData($notification),
                    'notifiable' => $this->getNotifiableData($notification),
                    'comments_count' => $this->getCommentsCount($notification),
                    'reactions_summary' => $this->getReactionsSummary($notification)
                ];
            });

            $response = [
                'notifications' => $formattedNotifications,
                'meta' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'total' => $notifications->total(),
                ],
                'unread_count' => $query->whereNull('read_at')->count()
            ];

            Log::info('Respuesta de notificaciones preparada', [
                'count' => count($formattedNotifications),
                'total' => $notifications->total()
            ]);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Error cargando notificaciones:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Error al cargar notificaciones',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function getAuthorData($notification)
    {
        if (!$notification->notifiable?->author) {
            return [
                'id' => null,
                'name' => 'Usuario eliminado',
                'profile_photo_url' => '/img/default-avatar.png'
            ];
        }

        try {
            $author = $notification->notifiable->author;
            return [
                'id' => $author->id,
                'name' => $author->name,
                'profile_photo_url' => $author->profile_photo_url ?? '/img/default-avatar.png'
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo datos del autor', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            return [
                'id' => null,
                'name' => 'Error al cargar usuario',
                'profile_photo_url' => '/img/default-avatar.png'
            ];
        }
    }

    private function getNotifiableData($notification)
    {
        if (!$notification->notifiable) {
            return [
                'id' => null,
                'type' => 'deleted',
                'title' => 'Contenido eliminado',
                'content' => null
            ];
        }

        try {
            return [
                'id' => $notification->notifiable->id,
                'type' => $notification->type,
                'title' => $notification->notifiable->title ?? 'Sin título',
                'content' => $notification->notifiable->content ?? null,
                'news_title' => $notification->data['news_title'] ?? null,
                'comment_content' => $notification->data['comment_content'] ?? null,
                'reaction_type' => $notification->data['reaction_type'] ?? null
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo datos notificables', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            return [
                'id' => null,
                'type' => 'error',
                'title' => 'Error al cargar contenido',
                'content' => null
            ];
        }
    }

    private function getCommentsCount($notification)
    {
        try {
            if ($notification->notifiable && method_exists($notification->notifiable, 'comments')) {
                return $notification->notifiable->comments()->count();
            }
            return 0;
        } catch (\Exception $e) {
            Log::error('Error obteniendo conteo de comentarios', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    private function getReactionsSummary($notification)
    {
        try {
            if ($notification->notifiable && method_exists($notification->notifiable, 'reactions')) {
                return $notification->notifiable->reactions()
                    ->select('emoji_type')
                    ->selectRaw('COUNT(*) as count')
                    ->groupBy('emoji_type')
                    ->get();
            }
            return [];
        } catch (\Exception $e) {
            Log::error('Error obteniendo resumen de reacciones', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    public function markAsRead(Notification $notification)
    {
        try {
            $notification->update(['read_at' => now()]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error marcando notificación como leída', [
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'error' => 'Error al marcar como leída'
            ], 500);
        }
    }

    public function markAllAsRead(Request $request)
    {
        try {
            $user = $request->user();
            Notification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error marcando todas las notificaciones como leídas', [
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'error' => 'Error al marcar todas como leídas'
            ], 500);
        }
    }
}
