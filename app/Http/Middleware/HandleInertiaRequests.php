<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'profile_photo_url' => $request->user()->profile_photo_url,
                    'roles' => $request->user()->roles->map(function($role) {
                        return [
                            'id' => $role->id,
                            'name' => $role->name,
                            'slug' => $role->slug,
                        ];
                    }),
                    // Agregar una bandera para determinar el rol
                    'isAdmin' => $request->user()->roles->contains('slug', 'admin'),
                    'isMember' => $request->user()->roles->contains('slug', 'member'),
                    // Agregar la ruta de inicio por defecto según el rol
                    'defaultRoute' => $request->user()->roles->contains('slug', 'admin')
                        ? 'dashboard'
                        : 'news.all',
                ] : null,
            ],
            // Compartir las rutas disponibles según el rol
            'availableRoutes' => $request->user() ? [
                'canAccessDashboard' => $request->user()->roles->contains('slug', 'admin'),
                'canAccessUsers' => $request->user()->roles->contains('slug', 'admin'),
                'canAccessRoles' => $request->user()->roles->contains('slug', 'admin'),
                'canAccessCommunities' => $request->user()->roles->contains('slug', 'admin'),
                'canAccessNews' => $request->user()->roles->contains('slug', 'admin'),
            ] : [],
            // Flash messages
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            // Jetstream/Fortify features
            'jetstream' => [
                'managesProfilePhotos' => config('jetstream.managesProfilePhotos'),
                'hasApiFeatures' => config('jetstream.hasApiFeatures'),
                'hasTeamFeatures' => config('jetstream.hasTeamFeatures'),
            ],
        ]);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @return string[]
     */
    public function rootView(Request $request): string
    {
        if ($request->user() && !$request->user()->roles->contains('slug', 'admin') && $request->is('dashboard')) {
            return redirect()->route('news.all')->getMessage();
        }

        return $this->rootView;
    }
}
