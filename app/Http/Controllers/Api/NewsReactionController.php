<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NewsReactionController extends Controller
{
    public function toggleReaction(Request $request, News $news)
    {
        try {
            // Validar acceso a la noticia si pertenece a una comunidad
            if ($news->community && !$news->community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para reaccionar a esta noticia'
                ], 403);
            }

            $validated = $request->validate([
                'emoji_type' => 'required|string'
            ]);

            $user = Auth::user();

            // Buscar si ya existe una reacción del mismo tipo
            $existingReaction = $news->reactions()
                ->where('user_id', $user->id)
                ->where('emoji_type', $validated['emoji_type'])
                ->first();

            if ($existingReaction) {
                $existingReaction->delete();
                $action = 'removed';
                $message = 'Reacción eliminada exitosamente';
            } else {
                $news->reactions()->create([
                    'user_id' => $user->id,
                    'emoji_type' => $validated['emoji_type'],
                    'emoji_count' => 1
                ]);
                $action = 'added';
                $message = 'Reacción agregada exitosamente';
            }

            // Obtener el resumen actualizado de reacciones
            $reactionsSummary = $news->getReactionsSummary();

            // Calcular tiempo transcurrido para cada reacción
            $reactionsWithTime = $news->reactions()
                ->with('user')
                ->get()
                ->map(function ($reaction) {
                    return [
                        'id' => $reaction->id,
                        'user' => [
                            'id' => $reaction->user->id,
                            'name' => $reaction->user->name
                        ],
                        'emoji_type' => $reaction->emoji_type,
                        'time_ago' => $reaction->created_at->diffForHumans(),
                        'created_at' => $reaction->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'action' => $action,
                    'reactions_summary' => $reactionsSummary,
                    'reactions_details' => $reactionsWithTime,
                    'total_reactions' => $news->reactions()->count()
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en reacción: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'news_id' => $news->id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la reacción',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getReactions(News $news)
    {
        try {
            if ($news->community && !$news->community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para ver las reacciones de esta noticia'
                ], 403);
            }

            $reactionsSummary = $news->getReactionsSummary();
            $reactionsWithTime = $news->reactions()
                ->with('user')
                ->get()
                ->map(function ($reaction) {
                    return [
                        'id' => $reaction->id,
                        'user' => [
                            'id' => $reaction->user->id,
                            'name' => $reaction->user->name
                        ],
                        'emoji_type' => $reaction->emoji_type,
                        'time_ago' => $reaction->created_at->diffForHumans(),
                        'created_at' => $reaction->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'reactions_summary' => $reactionsSummary,
                    'reactions_details' => $reactionsWithTime,
                    'total_reactions' => $news->reactions()->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener reacciones: ' . $e->getMessage(), [
                'news_id' => $news->id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las reacciones',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
