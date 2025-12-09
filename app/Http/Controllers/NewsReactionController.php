<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendReactionNotification;

class NewsReactionController extends Controller
{
    public function toggleReaction(Request $request, News $news)
    {
        try {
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
            } else {
                $reaction = $news->reactions()->create([
                    'user_id' => $user->id,
                    'emoji_type' => $validated['emoji_type'],
                    'emoji_count' => 1
                ]);
                $action = 'added';

                // Despachar job para notificar a los miembros de la comunidad
                SendReactionNotification::dispatch($reaction);
            }

            // Obtener el resumen actualizado de reacciones
            $reactionsSummary = $news->getReactionsSummary();

            // Calcular tiempo transcurrido para cada reacción
            $reactionsWithTime = $news->reactions()
                ->with('user')
                ->get()
                ->map(function ($reaction) {
                    return [
                        'user' => $reaction->user->name,
                        'emoji_type' => $reaction->emoji_type,
                        'time_ago' => $reaction->created_at->diffForHumans(),
                    ];
                });

            return response()->json([
                'success' => true,
                'action' => $action,
                'reactions_summary' => $reactionsSummary,
                'reactions_details' => $reactionsWithTime
            ]);
        } catch (\Exception $e) {
            Log::error('Error en reacción: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la reacción'
            ], 500);
        }
    }
}
