<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;
use App\Models\Community;

class NewsPolicy
{
    /**
     * Verifica si el usuario puede ver las noticias de una comunidad.
     */
    public function view(User $user, Community $community): bool
{
    // Acceso directo para admin
    if ($user->hasRole('admin')) {
        return true;
    }

    // Permitir acceso a los miembros de la comunidad
    return $community->members->contains($user->id);
}

    public function viewAll(User $user): bool
    {
        // Todos los usuarios autenticados pueden ver allNews
        return true;
    }

    /**
     * Verifica si el usuario puede crear noticias en una comunidad.
     */
    public function createNews(User $user, Community $community): bool
    {
        // Si el usuario es administrador, tiene acceso total
        if ($user->hasRole('admin')) {
            return true;
        }

        // Si no es administrador, verifica si es miembro de la comunidad
        return $community->members->contains($user->id);
    }

    /**
     * Verifica si el usuario puede actualizar una noticia.
     */
    public function update(User $user, News $news): bool
    {
        // Si el usuario es administrador, tiene acceso total
        if ($user->hasRole('admin')) {
            return true;
        }

        // Si no es administrador, verifica si es el autor, un administrador de la comunidad o el dueño de la comunidad
        return $user->id === $news->user_id ||
               $news->community->admins->contains($user->id) ||
               $news->community->owner_id === $user->id;
    }

    /**
     * Verifica si el usuario puede eliminar una noticia.
     */
    public function delete(User $user, News $news): bool
    {
        // Si el usuario es administrador, tiene acceso total
        if ($user->hasRole('admin')) {
            return true;
        }

        // Si no es administrador, verifica si es el autor, un administrador de la comunidad o el dueño de la comunidad
        return $user->id === $news->user_id ||
               $news->community->admins->contains($user->id) ||
               $news->community->owner_id === $user->id;
    }

    /**
     * Verifica si el usuario puede publicar o despublicar una noticia.
     */
    public function publish(User $user, News $news): bool
    {
        // Si el usuario es administrador, tiene acceso total
        if ($user->hasRole('admin')) {
            return true;
        }

        // Si no es administrador, verifica si es un administrador de la comunidad o el dueño de la comunidad
        return $news->community->admins->contains($user->id) ||
               $news->community->owner_id === $user->id;
    }
}
