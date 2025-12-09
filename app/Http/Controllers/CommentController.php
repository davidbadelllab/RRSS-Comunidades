<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendCommentNotification;

class CommentController extends Controller
{
    /**
     * Obtener comentarios de una noticia.
     *
     * @param News $news
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(News $news)
    {
        try {
            $comments = $news->comments()
                ->with('author')
                ->orderByDesc('created_at')
                ->get();

            return response()->json([
                'success' => true,
                'comments' => $comments
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener comentarios: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar los comentarios'
            ], 500);
        }
    }

    /**
     * Almacenar un nuevo comentario.
     *
     * @param Request $request
     * @param News $news
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, News $news)
{
    try {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $comment = new Comment();
        $comment->content = $validated['content'];
        $comment->user_id = Auth::id();
        $comment->news_id = $news->id;
        $comment->save();

        // Despachar job para notificar a los miembros de la comunidad
        SendCommentNotification::dispatch($comment);

        // Procesar menciones
        $mentions = $this->extractMentions($validated['content']);
        if (!empty($mentions)) {
            // Usar attach en lugar de sync para mantener los timestamps
            foreach ($mentions as $userId) {
                $comment->mentions()->attach($userId, [
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Enviar notificaciones a los usuarios mencionados
            foreach ($mentions as $userId) {
                // Lógica para enviar notificaciones
            }
        }

        $comment->load('author');

        return response()->json([
            'success' => true,
            'message' => 'Comentario publicado exitosamente',
            'comment' => $comment
        ]);
    } catch (\Exception $e) {
        Log::error('Error al crear comentario: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error al publicar el comentario'
        ], 500);
    }
}

    /**
     * Eliminar un comentario.
     *
     * @param News $news
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(News $news, Comment $comment)
    {
        try {
            if ($comment->user_id !== Auth::id() && !Auth::user()->isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para eliminar este comentario'
                ], 403);
            }

            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comentario eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error al eliminar comentario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el comentario'
            ], 500);
        }
    }

    /**
     * Extraer IDs de usuarios mencionados del contenido.
     *
     * @param string $content
     * @return array
     */
    private function extractMentions($content)
    {
        preg_match_all('/@([a-zA-Z0-9_]+)/', $content, $matches);

        if (empty($matches[1])) {
            return [];
        }

        // Obtener IDs de usuarios mencionados
        return User::whereIn('username', $matches[1])
            ->pluck('id')
            ->toArray();
    }
}
