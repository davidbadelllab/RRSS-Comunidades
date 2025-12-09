<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    public function index(Request $request, Community $community = null)
    {
        try {
            $query = $community ? $community->news() : News::query();

            if ($community && !$community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes acceso a esta comunidad'
                ], 403);
            }

            $news = $query->with(['author', 'community', 'reactions', 'comments'])
                ->latest()
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener noticias: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar las noticias',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function store(Request $request, Community $community = null)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'image' => 'nullable|image|max:2048'
            ]);

            if ($community && !$community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para publicar en esta comunidad'
                ], 403);
            }

            $news = new News($validated);
            $news->author_id = Auth::id();

            if ($community) {
                $news->community_id = $community->id;
            }

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('news-images', 'public');
                $news->image_path = $path;
            }

            $news->save();

            return response()->json([
                'success' => true,
                'message' => 'Noticia creada exitosamente',
                'data' => $news->load(['author', 'community'])
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al crear noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la noticia',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function show(News $news)
    {
        try {
            if ($news->community && !$news->community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes acceso a esta noticia'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $news->load(['author', 'community', 'reactions', 'comments'])
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar la noticia',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function react(News $news, Request $request)
    {
        try {
            $request->validate([
                'emoji_type' => 'required|string'
            ]);

            if ($news->community && !$news->community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para reaccionar a esta noticia'
                ], 403);
            }

            $reaction = $news->reactions()->updateOrCreate(
                [
                    'user_id' => Auth::id()
                ],
                [
                    'emoji_type' => $request->emoji_type
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Reacción registrada exitosamente',
                'data' => $reaction
            ]);

        } catch (\Exception $e) {
            Log::error('Error al reaccionar a noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar la reacción',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function toggleLike(News $news)
    {
        try {
            if ($news->community && !$news->community->members->contains(Auth::id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para dar like a esta noticia'
                ], 403);
            }

            $liked = $news->likes()->toggle(Auth::id());

            return response()->json([
                'success' => true,
                'message' => count($liked['attached']) > 0 ? 'Like agregado' : 'Like removido',
                'data' => [
                    'liked' => count($liked['attached']) > 0,
                    'likes_count' => $news->likes()->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error al toggle like: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el like',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function update(Request $request, News $news)
    {
        try {
            if ($news->author_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para editar esta noticia'
                ], 403);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'image' => 'nullable|image|max:2048'
            ]);

            $news->update($validated);

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('news-images', 'public');
                $news->update(['image_path' => $path]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Noticia actualizada exitosamente',
                'data' => $news->fresh(['author', 'community'])
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la noticia',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function destroy(News $news)
    {
        try {
            if ($news->author_id !== Auth::id() &&
                (!$news->community || !$news->community->admins->contains(Auth::id()))) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para eliminar esta noticia'
                ], 403);
            }

            $news->delete();

            return response()->json([
                'success' => true,
                'message' => 'Noticia eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al eliminar noticia: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la noticia',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
