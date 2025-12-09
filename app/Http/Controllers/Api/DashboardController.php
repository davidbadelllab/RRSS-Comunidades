<?php

namespace App\Http\Controllers\Api;

use App\Models\News;
use App\Models\Community;
use App\Models\Comment;
use App\Models\NewsReaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();

            $userCommunities = DB::table('community_user')
                ->where('user_id', $user->id)
                ->pluck('community_id')
                ->toArray();

            Log::info('User Communities:', ['communities' => $userCommunities]);

            if (empty($userCommunities)) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'stats' => $this->getDefaultStats(),
                        'topCommunities' => [],
                        'recentActivity' => [],
                        'topPosts' => [],
                        'message' => 'No perteneces a ninguna comunidad.'
                    ]
                ]);
            }

            $dateRange = $this->getDateRange($request);

            $dashboardData = [
                'stats' => $this->getGeneralStats($userCommunities, $dateRange),
                'topCommunities' => $this->getTopCommunities($userCommunities, $dateRange),
                'recentActivity' => $this->getRecentActivity($userCommunities),
                'topPosts' => $this->getTopPosts($userCommunities, $dateRange)
            ];

            Log::info('Dashboard Data:', [
                'user_id' => $user->id,
                'date_range' => $dateRange,
                'stats' => $dashboardData['stats'],
                'top_communities_count' => count($dashboardData['topCommunities']),
                'recent_activity_count' => count($dashboardData['recentActivity']),
                'top_posts_count' => count($dashboardData['topPosts'])
            ]);

            return response()->json([
                'success' => true,
                'data' => $dashboardData
            ]);

        } catch (\Exception $e) {
            Log::error('Dashboard Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id ?? null,
                'communities' => $userCommunities ?? []
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al cargar el dashboard',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'data' => [
                    'stats' => $this->getDefaultStats(),
                    'topCommunities' => [],
                    'recentActivity' => [],
                    'topPosts' => []
                ]
            ], 500);
        }
    }

    private function getDateRange(Request $request): array
    {
        try {
            $end = $request->input('end_date')
                ? Carbon::parse($request->input('end_date'))
                : Carbon::now();

            $start = $request->input('start_date')
                ? Carbon::parse($request->input('start_date'))
                : $end->copy()->subDays(30);

            return [
                'start' => $start->startOfDay(),
                'end' => $end->endOfDay()
            ];
        } catch (\Exception $e) {
            Log::warning('Error parsing date range, using default', [
                'error' => $e->getMessage()
            ]);

            return [
                'start' => Carbon::now()->subDays(30)->startOfDay(),
                'end' => Carbon::now()->endOfDay()
            ];
        }
    }

    private function getGeneralStats(array $communityIds, array $dateRange): array
    {
        try {
            // Publicaciones
            $newsCount = News::whereIn('community_id', $communityIds)
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->count();

            $recentNewsCount = News::whereIn('community_id', $communityIds)
                ->where('created_at', '>=', Carbon::now()->subWeek())
                ->count();

            // Reacciones
            $reactionStats = DB::table('news_reactions')
                ->join('news', 'news_reactions.news_id', '=', 'news.id')
                ->whereIn('news.community_id', $communityIds)
                ->whereBetween('news_reactions.created_at', [$dateRange['start'], $dateRange['end']])
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('COUNT(DISTINCT news_reactions.user_id) as unique_users'),
                    DB::raw('COUNT(DISTINCT emoji_type) as unique_emojis')
                )
                ->first();

            // Comentarios
            $commentStats = DB::table('comments')
                ->join('news', 'comments.news_id', '=', 'news.id')
                ->whereIn('news.community_id', $communityIds)
                ->whereBetween('comments.created_at', [$dateRange['start'], $dateRange['end']])
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('COUNT(DISTINCT comments.user_id) as unique_users')
                )
                ->first();

            return [
                [
                    'name' => 'Publicaciones',
                    'value' => number_format($newsCount),
                    'change' => $this->calculateGrowthPercentage($recentNewsCount, $newsCount),
                    'changeType' => ($recentNewsCount > 0) ? 'increase' : 'decrease'
                ],
                [
                    'name' => 'Reacciones',
                    'value' => number_format($reactionStats->total ?? 0),
                    'subtext' => ($reactionStats->unique_emojis ?? 0) . " tipos diferentes",
                    'change' => '+0%',
                    'changeType' => 'increase'
                ],
                [
                    'name' => 'Comentarios',
                    'value' => number_format($commentStats->total ?? 0),
                    'subtext' => ($commentStats->unique_users ?? 0) . " usuarios únicos",
                    'change' => '+0%',
                    'changeType' => 'increase'
                ],
                [
                    'name' => 'Usuarios Activos',
                    'value' => number_format($reactionStats->unique_users ?? 0),
                    'change' => '+0%',
                    'changeType' => 'increase'
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Error en getGeneralStats: ' . $e->getMessage());
            return $this->getDefaultStats();
        }
    }


    private function getDefaultStats(): array
    {
        return [
            [
                'name' => 'Publicaciones',
                'value' => '0',
                'change' => '+0%',
                'changeType' => 'increase'
            ],
            [
                'name' => 'Reacciones',
                'value' => '0',
                'subtext' => '0 tipos diferentes',
                'change' => '+0%',
                'changeType' => 'increase'
            ],
            [
                'name' => 'Comentarios',
                'value' => '0',
                'subtext' => '0 usuarios únicos',
                'change' => '+0%',
                'changeType' => 'increase'
            ],
            [
                'name' => 'Usuarios Activos',
                'value' => '0',
                'change' => '+0%',
                'changeType' => 'increase'
            ]
        ];
    }

    private function getTopCommunities(array $communityIds, array $dateRange): array
    {
        try {
            Log::info('Obteniendo top communities', [
                'community_ids' => $communityIds,
                'date_range' => $dateRange
            ]);

            $communities = DB::table('communities')
                ->leftJoin('news', function($join) use ($dateRange) {
                    $join->on('communities.id', '=', 'news.community_id')
                         ->whereBetween('news.created_at', [$dateRange['start'], $dateRange['end']]);
                })
                ->leftJoin('news_reactions', 'news.id', '=', 'news_reactions.news_id')
                ->whereIn('communities.id', $communityIds)
                ->groupBy('communities.id', 'communities.name', 'communities.logo_path')
                ->select(
                    'communities.id',
                    'communities.name',
                    'communities.logo_path',
                    DB::raw('COUNT(DISTINCT news.id) as news_count'),
                    DB::raw('COUNT(DISTINCT news_reactions.id) as reactions_count')
                )
                ->orderByDesc('news_count')
                ->limit(5)
                ->get();

            Log::info('Resultados de communities:', [
                'data' => $communities->toArray()
            ]);

            return $communities->map(function ($community) {
                $newsCount = (int)$community->news_count;
                $reactionsCount = (int)$community->reactions_count;

                return [
                    'id' => $community->id,
                    'name' => $community->name,
                    'logo_path' => $community->logo_path,
                    'news_count' => $newsCount,
                    'reactions_count' => $reactionsCount,
                    'engagement_rate' => $newsCount > 0
                        ? round(($reactionsCount / $newsCount) * 100, 2)
                        : 0
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error('Error en getTopCommunities: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    private function getRecentActivity(array $communityIds): array
    {
        try {
            return DB::table('news')
                ->join('users', 'news.user_id', '=', 'users.id')
                ->join('communities', 'news.community_id', '=', 'communities.id')
                ->select(
                    'news.id',
                    'news.title',
                    'users.name as author_name',
                    'communities.name as community_name',
                    'news.created_at',
                    DB::raw('(SELECT COUNT(*) FROM news_reactions WHERE news_id = news.id) as reaction_count'),
                    DB::raw('(SELECT COUNT(*) FROM comments WHERE news_id = news.id) as comment_count')
                )
                ->whereIn('news.community_id', $communityIds)
                ->orderByDesc('news.created_at')
                ->limit(5)
                ->get()
                ->map(function ($news) {
                    return (array)$news;
                })
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error en getRecentActivity: ' . $e->getMessage());
            return [];
        }
    }

    private function calculateEngagementRate($community): float
    {
        if ($community->news_count == 0) return 0;
        return round(($community->reactions_count / $community->news_count) * 100, 2);
    }

    private function calculateGrowthPercentage($current, $total): string
    {
        if ($total == 0) return '+0%';
        $growth = ($current / $total) * 100;
        return ($growth >= 0 ? '+' : '') . number_format($growth, 1) . '%';
    }


    private function getTopPosts(array $communityIds, array $dateRange): array
{
    try {
        Log::info('Obteniendo top posts', [
            'community_ids' => $communityIds,
            'date_range' => $dateRange
        ]);

        $posts = DB::table('news')
            ->select(
                'news.id',
                'news.title',
                'news.content',
                'news.created_at',
                'news.community_id',
                'news.user_id',
                'communities.name as community_name',
                'users.name as author_name',
                DB::raw('(SELECT COUNT(*) FROM news_reactions WHERE news_id = news.id) as total_reactions'),
                DB::raw('(SELECT COUNT(*) FROM comments WHERE news_id = news.id) as comments_count'),
                DB::raw('DATEDIFF(NOW(), news.created_at) as created_days_ago')
            )
            ->join('communities', 'news.community_id', '=', 'communities.id')
            ->join('users', 'news.user_id', '=', 'users.id')
            ->whereIn('news.community_id', $communityIds)
            ->whereBetween('news.created_at', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc(DB::raw('(SELECT COUNT(*) FROM news_reactions WHERE news_id = news.id)'))
            ->limit(5)
            ->get();

        Log::info('Posts encontrados:', ['count' => $posts->count()]);

        return $posts->map(function ($post) {
            // Obtener las reacciones más populares
            $topReactions = DB::table('news_reactions')
                ->select('emoji_type', DB::raw('COUNT(*) as count'))
                ->where('news_id', $post->id)
                ->groupBy('emoji_type')
                ->orderByDesc('count')
                ->limit(3)
                ->get();

            $daysAgo = max($post->created_days_ago, 1);
            $engagementScore = $this->calculatePostEngagement(
                $post->total_reactions,
                $post->comments_count,
                $daysAgo
            );

            return [
                'id' => $post->id,
                'title' => $post->title,
                'content' => Str::limit($post->content, 150),
                'created_at' => $post->created_at,
                'community_name' => $post->community_name,
                'author_name' => $post->author_name,
                'total_reactions' => $post->total_reactions,
                'comments_count' => $post->comments_count,
                'created_days_ago' => $daysAgo,
                'top_reactions' => $topReactions,
                'engagement_score' => $engagementScore
            ];
        })->toArray();

    } catch (\Exception $e) {
        Log::error('Error en getTopPosts: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return [];
    }
}
    private function calculatePostEngagement(int $reactions, int $comments, int $daysAgo): float
{
    $daysAgo = max($daysAgo, 1); // Evitar división por cero
    $totalInteractions = $reactions + ($comments * 2); // Los comentarios valen el doble
    $dailyInteractions = $totalInteractions / $daysAgo;

    // Normalizar a un porcentaje (asumiendo que 10 interacciones/día es el 100%)
    return min(round(($dailyInteractions / 10) * 100, 2), 100);
}

public function exportCommunityData(Request $request)
    {
        try {
            $request->validate([
                'communityId' => 'required|exists:communities,id',
                'startDate' => 'required|date',
                'endDate' => 'required|date|after_or_equal:startDate'
            ]);

            // Verificar permisos
            $user = Auth::user();
            $community = Community::findOrFail($request->communityId);

            if (!$community->members->contains($user->id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para exportar datos de esta comunidad'
                ], 403);
            }

            $data = DB::table('news')
                ->join('users', 'news.user_id', '=', 'users.id')
                ->where('news.community_id', $request->communityId)
                ->whereBetween('news.created_at', [
                    $request->startDate . ' 00:00:00',
                    $request->endDate . ' 23:59:59'
                ])
                ->select([
                    'users.name as user_name',
                    'news.created_at',
                    'news.content',
                    'news.image_path'
                ])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Datos exportados exitosamente'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error en exportCommunityData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar los datos',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
