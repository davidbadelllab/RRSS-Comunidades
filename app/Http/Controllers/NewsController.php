<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;

use App\Models\News;
use App\Models\Community;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Jobs\SendNewsNotification;

class NewsController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra todas las noticias (globales).
     */
    public function all()
    {
        try {
            $news = News::with(['author', 'community'])
                ->orderByDesc('created_at')
                ->paginate(10);

            $userCommunities = Auth::user()->communities;

            if ($userCommunities->isEmpty()) {
                return redirect()->route('communities.index')
                    ->with('error', 'Debes pertenecer a una comunidad para crear noticias.');
            }

            $userCommunity = $userCommunities->first();

            return Inertia::render('News/AllNews', [
                'news' => $news,
                'userCommunity' => $userCommunity
            ]);
        } catch (\Exception $e) {
            Log::error('Error al cargar todas las noticias: ' . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudieron cargar las noticias.');
        }
    }

    /**
     * Muestra las noticias de una comunidad específica.
     */
    public function index()
    {
        try {
            $userCommunities = Auth::user()->communities
                ->pluck('communities.id');

            if ($userCommunities->isEmpty()) {
                return Inertia::render('News/Index', [
                    'news' => null,
                    'message' => 'No perteneces a ninguna comunidad.'
                ]);
            }

            $news = News::whereIn('community_id', $userCommunities)
                ->with(['author', 'community'])
                ->orderByDesc('created_at')
                ->paginate(10);

            return Inertia::render('News/Index', [
                'news' => $news
            ]);
        } catch (\Exception $e) {
            Log::error('Error al cargar noticias del usuario: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar las noticias.');
        }
    }

    /**
     * Muestra el formulario para crear una noticia.
     */
    public function create(Community $community)
    {
        try {
            $this->authorize('createNews', $community);

            return Inertia::render('News/Create', [
                'community' => $community->load('members')
            ]);
        } catch (\Exception $e) {
            Log::error('Error al mostrar formulario de creación: ' . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo acceder al formulario de creación.');
        }
    }

    /**
     * Almacena una nueva noticia.
     */
    public function store(Request $request)
    {
        try {
            try {
                Log::info('Iniciando creación de noticia', [
                    'user_id' => Auth::id(),
                    'has_image' => $request->hasFile('image'),
                    'content_length' => strlen($request->input('content'))
                ]);

                DB::beginTransaction();

                $validatedData = $request->validate([
                    'title' => 'required|string|max:255',
                    'content' => 'required|string',
                    'community_id' => 'required|exists:communities,id',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                ]);

                // Crear la noticia
                $news = new News();
                $news->title = $validatedData['title'];
                $news->content = $validatedData['content'];
                $news->community_id = $validatedData['community_id'];
                $news->user_id = Auth::id();

                if (isset($validatedData['image'])) {
                    $path = $validatedData['image']->store('news-images', 'public');
                    $news->image_path = $path;
                    Log::info('Imagen guardada en: ' . $path);
                }


                $news->save();
                Log::info('Noticia guardada con ID: ' . $news->id);

                // Cargar las relaciones necesarias
                $news->load(['author', 'community']);

                if (!$news->community) {
                    throw new \Exception('No se pudo encontrar la comunidad especificada');
                }

                // Despachar job para notificar a los miembros de la comunidad
                SendNewsNotification::dispatch($news);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Noticia creada exitosamente',
                    'news' => $news->load(['author', 'community'])
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error al crear noticia: ' . $e->getMessage(), [
                    'exception' => $e,
                    'request' => $request->all()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear la noticia: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            Log::critical('Error crítico en NewsController@store: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error crítico al crear la noticia: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra una noticia específica.
     */
   public function show(Community $community, News $news)
    {
        try {
            $this->authorize('view', $community);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            return Inertia::render('News/Show', [
                'community' => $community,
                'news' => $news->load('author'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error al mostrar noticia: ' . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo mostrar la noticia.');
        }
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Community $community, News $news)
    {
        try {
            $this->authorize('update', $news);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            return Inertia::render('News/Edit', [
                'community' => $community,
                'news' => $news->load('author')
            ]);
        } catch (\Exception $e) {
            Log::error('Error al mostrar formulario de edición: ' . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo acceder al formulario de edición.');
        }
    }

    /**
     * Actualiza una noticia.
     */
    public function update(Request $request, Community $community, News $news)
    {
        try {
            DB::beginTransaction();

            $this->authorize('update', $news);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            $validated = $request->validate([
                'content' => 'required|string|max:10000',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($request->hasFile('image')) {
                // Eliminar imagen anterior si existe
                if ($news->image_path) {
                    Storage::disk('public')->delete($news->image_path);
                }
                $validated['image_path'] = $request->file('image')->store('news-images', 'public');
            }

            $news->update($validated);
            DB::commit();

            return redirect()->route('communities.news.show', [
                'community' => $community,
                'news' => $news
            ])->with('success', 'Noticia actualizada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar noticia: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar la noticia.');
        }
    }

    /**
     * Elimina una noticia.
     */
    public function destroy(Community $community, News $news)
    {
        try {
            DB::beginTransaction();

            $this->authorize('delete', $news);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            // Eliminar imagen si existe
            if ($news->image_path) {
                Storage::disk('public')->delete($news->image_path);
            }

            $news->delete();
            DB::commit();

            return redirect()->route('communities.news.index', $community)
                ->with('success', 'Noticia eliminada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar noticia: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al eliminar la noticia.');
        }
    }

    /**
     * Publica una noticia.
     */
    public function publish(Community $community, News $news)
    {
        try {
            $this->authorize('publish', $news);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            $news->publish();
            return back()->with('success', 'Noticia publicada exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al publicar noticia: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al publicar la noticia.');
        }
    }

    /**
     * Despublica una noticia.
     */
    public function unpublish(Community $community, News $news)
    {
        try {
            $this->authorize('publish', $news);

            if ($news->community_id !== $community->id) {
                throw new \Exception('Esta noticia no pertenece a la comunidad especificada.');
            }

            $news->unpublish();
            return back()->with('success', 'Noticia despublicada exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al despublicar noticia: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al despublicar la noticia.');
        }
    }


    public function toggleLike(News $news)
    {
        try {
            $user = Auth::user();
            $emojiType = '👍'; // Emoji por defecto para likes

            $existingReaction = $news->reactions()
                ->where('user_id', $user->id)
                ->where('emoji_type', $emojiType)
                ->first();

            if ($existingReaction) {
                $existingReaction->delete();
                $action = 'removed';
            } else {
                $news->reactions()->create([
                    'user_id' => $user->id,
                    'emoji_type' => $emojiType
                ]);
                $action = 'added';
            }

            return response()->json([
                'success' => true,
                'action' => $action,
                'reactions_summary' => $news->getReactionsSummary(),
                'reaction_count' => $news->getReactionCount($emojiType),
                'user_has_reacted' => $news->hasUserReaction($user->id, $emojiType)
            ]);

        } catch (\Exception $e) {
            Log::error('Error en toggle like: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la acción'
            ], 500);
        }
    }

   public function react(Request $request, News $news)
    {
        try {
            // Validación más estricta con reglas específicas para emojis
            $validated = $request->validate([
                'emoji_type' => ['required', 'string', 'max:8', 'regex:/[\x{1F300}-\x{1F9FF}]/u']
            ]);

            $user = Auth::user();
            $emojiType = $validated['emoji_type'];

            // Usar transacción para asegurar la integridad de los datos
            return DB::transaction(function () use ($news, $user, $emojiType) {
                // Usar updateOrCreate para optimizar la consulta
                $existingReaction = $news->reactions()
                    ->where('user_id', $user->id)
                    ->where('emoji_type', $emojiType)
                    ->lockForUpdate()
                    ->first();

                if ($existingReaction) {
                    $existingReaction->delete();
                    $action = 'removed';
                } else {
                    // Usar create con los campos específicos para optimizar
                    $news->reactions()->create([
                        'user_id' => $user->id,
                        'emoji_type' => $emojiType,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    $action = 'added';
                }

                // Obtener el resumen actualizado usando una sola consulta
                $reactionsSummary = $news->reactions()
                    ->select('emoji_type', DB::raw('COUNT(*) as count'))
                    ->groupBy('emoji_type')
                    ->pluck('count', 'emoji_type')
                    ->toArray();

                // Cachear los resultados
                Cache::put("news_{$news->id}_reactions", $reactionsSummary, now()->addMinutes(5));

                return response()->json([
                    'success' => true,
                    'action' => $action,
                    'reactions_summary' => $reactionsSummary,
                    'updated_at' => now()->toIso8601String()
                ]);
            });
        } catch (ValidationException $e) {
            Log::warning('Validación fallida en reacción:', [
                'news_id' => $news->id,
                'user_id' => Auth::id(),
                'errors' => $e->errors()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Emoji no válido',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
Log::error('Error en reacción:', [
                'news_id' => $news->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la reacción'
            ], 500);
        }
    }
}
