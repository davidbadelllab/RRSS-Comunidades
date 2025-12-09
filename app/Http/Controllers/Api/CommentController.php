<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
                ->with(['author', 'mentions'])
                ->orderByDesc('created_at')
                ->get()
                ->map(function ($comment) {
                    return [
                        'id' => $comment->id,
                        'content' => $comment->content,
                        'created_at' => $comment->created_at,
                        'updated_at' => $comment->updated_at,
                        'author' => [
                            'id' => $comment->author->id,
                            'name' => $comment->author->name,
                            'avatar' => $comment->author->profile_photo_url
                        ],
                        'mentions' => $comment->mentions->map(function ($user) {
                            return [
                                'id' => $user->id,
                                'username' => $user->username
                            ];
                        })
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $comments
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener comentarios: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar los comentarios',
                'error' => config('app.debug') ? $e->getMessage() : null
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

            // Procesar menciones
            $mentions = $this->extractMentions($validated['content']);
            if (!empty($mentions)) {
                foreach ($mentions as $userId) {
                    $comment->mentions()->attach($userId, [
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    // Aquí podrías implementar las notificaciones
                    // Ejemplo: Notification::send(User::find($userId), new UserMentioned($comment));
                }
            }

            // Cargar las relaciones necesarias
            $comment->load(['author', 'mentions']);

            return response()->json([
                'success' => true,
                'message' => 'Comentario publicado exitosamente',
                'data' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created_at' => $comment->created_at,
                    'author' => [
                        'id' => $comment->author->id,
                        'name' => $comment->author->name,
                        'avatar' => $comment->author->profile_photo_url
                    ],
                    'mentions' => $comment->mentions->map(function ($user) {
                        return [
                            'id' => $user->id,
                            'username' => $user->username
                        ];
                    })
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear comentario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al publicar el comentario',
                'error' => config('app.debug') ? $e->getMessage() : null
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
            // Verificar que el comentario pertenece a la noticia
            if ($comment->news_id !== $news->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'El comentario no pertenece a esta noticia'
                ], 404);
            }

            // Verificar permisos
            if ($comment->user_id !== Auth::id() && !Auth::user()->isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para eliminar este comentario'
                ], 403);
            }

            $comment->mentions()->detach(); // Eliminar relaciones con menciones
            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comentario eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al eliminar comentario: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el comentario',
                'error' => config('app.debug') ? $e->getMessage() : null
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

        return User::whereIn('username', $matches[1])
            ->pluck('id')
            ->toArray();
    }
}
