<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

// Ruta principal
Route::get('/', function () {
   return Inertia::render('Welcome', [
       'canLogin' => Route::has('login'),
       'canRegister' => Route::has('register'),
       'laravelVersion' => Application::VERSION,
       'phpVersion' => PHP_VERSION,
   ]);
});

// Grupo de rutas autenticadas principales
Route::middleware([
   'auth:sanctum',
   config('jetstream.auth_session'),
   'verified',
])->group(function () {

   // Dashboard (solo admin)
   Route::get('/dashboard', [DashboardController::class, 'index'])
       ->name('dashboard')
       ->middleware('role:admin');

   // Rutas de notificaciones
   Route::controller(NotificationController::class)->group(function () {
       Route::get('/notifications', 'index')->name('notifications.index');
       Route::post('/notifications/{notification}/mark-as-read', 'markAsRead')->name('notifications.mark-as-read');
       Route::post('/notifications/mark-all-as-read', 'markAllAsRead')->name('notifications.mark-all-as-read');
   });

   // Rutas de noticias globales
   Route::controller(NewsController::class)->group(function () {
       Route::get('/news/all', 'all')->name('news.all');
       Route::get('/news', 'index')->name('news.index');
       Route::post('/news', 'store')->name('news.store');
       Route::post('/news/{news}/react', 'react')->name('news.react');
       Route::post('/news/{news}/toggle-like', 'toggleLike')->name('news.toggle-like');
   });

   // Rutas de comentarios
   Route::controller(CommentController::class)->group(function() {
       Route::get('/news/{news}/comments', 'index')->name('news.comments.index');
       Route::post('/news/{news}/comments', 'store')->name('news.comments.store');
       Route::delete('/news/{news}/comments/{comment}', 'destroy')->name('news.comments.destroy');
   });

   // Rutas para gestión de comunidades
   Route::group([], function () {
       // CRUD de comunidades
       Route::resource('communities', CommunityController::class);

       // Acciones específicas de comunidades
       Route::controller(CommunityController::class)->group(function () {
           Route::post('communities/{community}/join', 'join')->name('communities.join');
           Route::post('communities/{community}/leave', 'leave')->name('communities.leave');
           Route::post('communities/{community}/toggle-admin', 'toggleAdmin')->name('communities.toggle-admin');
       });

       // Rutas de noticias específicas por comunidad
       Route::prefix('communities/{community}')->group(function () {
           // CRUD de noticias dentro de comunidades
           Route::resource('news', NewsController::class)->names([
               'index' => 'communities.news.index',
               'create' => 'communities.news.create',
               'store' => 'communities.news.store',
               'show' => 'communities.news.show',
               'edit' => 'communities.news.edit',
               'update' => 'communities.news.update',
               'destroy' => 'communities.news.destroy',
           ]);

           // Acciones de publicación de noticias
           Route::controller(NewsController::class)->group(function () {
               Route::post('news/{news}/publish', 'publish')->name('communities.news.publish');
               Route::post('news/{news}/unpublish', 'unpublish')->name('communities.news.unpublish');
           });
       });
   });

   // Rutas exclusivas para administradores
   Route::middleware('role:admin')->group(function () {
       // Gestión de usuarios
       Route::resource('users', UserManagementController::class);

       // Gestión de roles
       Route::resource('roles', RoleManagementController::class);
   });
});

// Ruta de fallback para manejar rutas no encontradas
Route::fallback(function () {
   return Inertia::render('Error/404');
});

// Ruta para exportar datos de la comunidad
Route::post('/export-community-data', [DashboardController::class, 'exportCommunityData'])
    ->name('export.community-data')
    ->middleware(['auth:sanctum', 'verified']);
