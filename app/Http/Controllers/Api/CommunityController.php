<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommunityController extends Controller
{
   use AuthorizesRequests;

   public function index()
   {
       try {
           $communities = Community::with('owner')
               ->withCount('members')
               ->paginate(10);

           $userCommunities = Auth::user()->communities()
               ->pluck('communities.id');

           return response()->json([
               'success' => true,
               'data' => [
                   'communities' => $communities,
                   'userCommunities' => $userCommunities
               ]
           ]);
       } catch (\Exception $e) {
           Log::error('Error al obtener comunidades: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al cargar las comunidades',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function store(Request $request)
   {
       try {
           $validated = $request->validate([
               'name' => ['required', 'string', 'max:255', 'unique:communities'],
               'description' => ['nullable', 'string'],
               'logo' => ['nullable', 'image', 'max:1024']
           ]);

           $community = Community::create([
               'name' => $validated['name'],
               'slug' => Str::slug($validated['name']),
               'description' => $validated['description'],
               'owner_id' => Auth::id()
           ]);

           if ($request->hasFile('logo')) {
               $path = $request->file('logo')->store('community-logos', 'public');
               $community->update(['logo_path' => $path]);
           }

           // Agregar creador como miembro admin
           $community->members()->attach(Auth::id(), ['is_admin' => true]);

           // Cargar relaciones
           $community->load(['owner', 'members']);

           return response()->json([
               'success' => true,
               'message' => 'Comunidad creada exitosamente',
               'data' => $community
           ], 201);

       } catch (\Illuminate\Validation\ValidationException $e) {
           return response()->json([
               'success' => false,
               'message' => 'Error de validación',
               'errors' => $e->errors()
           ], 422);
       } catch (\Exception $e) {
           Log::error('Error al crear comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al crear la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function show(Community $community)
   {
       try {
           $community->load(['owner', 'members']);

           return response()->json([
               'success' => true,
               'data' => [
                   'community' => $community,
                   'isMember' => $community->members->contains(Auth::id()),
                   'isAdmin' => $community->admins->contains(Auth::id()),
                   'isOwner' => $community->owner_id === Auth::id()
               ]
           ]);
       } catch (\Exception $e) {
           Log::error('Error al obtener comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al cargar la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function update(Request $request, Community $community)
   {
       try {
           $this->authorize('update', $community);

           $validated = $request->validate([
               'name' => ['required', 'string', 'max:255', 'unique:communities,name,' . $community->id],
               'description' => ['nullable', 'string'],
               'logo' => ['nullable', 'image', 'max:1024']
           ]);

           $community->update([
               'name' => $validated['name'],
               'slug' => Str::slug($validated['name']),
               'description' => $validated['description']
           ]);

           if ($request->hasFile('logo')) {
               $path = $request->file('logo')->store('community-logos', 'public');
               $community->update(['logo_path' => $path]);
           }

           return response()->json([
               'success' => true,
               'message' => 'Comunidad actualizada exitosamente',
               'data' => $community->fresh(['owner', 'members'])
           ]);

       } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
           return response()->json([
               'success' => false,
               'message' => 'No tienes permiso para actualizar esta comunidad'
           ], 403);
       } catch (\Illuminate\Validation\ValidationException $e) {
           return response()->json([
               'success' => false,
               'message' => 'Error de validación',
               'errors' => $e->errors()
           ], 422);
       } catch (\Exception $e) {
           Log::error('Error al actualizar comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al actualizar la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function destroy(Community $community)
   {
       try {
           $this->authorize('delete', $community);

           $community->delete();

           return response()->json([
               'success' => true,
               'message' => 'Comunidad eliminada exitosamente'
           ]);

       } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
           return response()->json([
               'success' => false,
               'message' => 'No tienes permiso para eliminar esta comunidad'
           ], 403);
       } catch (\Exception $e) {
           Log::error('Error al eliminar comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al eliminar la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function join(Community $community)
   {
       try {
           if (!$community->members->contains(Auth::id())) {
               $community->members()->attach(Auth::id());

               return response()->json([
                   'success' => true,
                   'message' => 'Te has unido a la comunidad exitosamente'
               ]);
           }

           return response()->json([
               'success' => false,
               'message' => 'Ya eres miembro de esta comunidad'
           ], 400);

       } catch (\Exception $e) {
           Log::error('Error al unirse a la comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al unirse a la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function leave(Community $community)
   {
       try {
           if ($community->owner_id === Auth::id()) {
               return response()->json([
                   'success' => false,
                   'message' => 'El propietario no puede abandonar la comunidad'
               ], 400);
           }

           $community->members()->detach(Auth::id());

           return response()->json([
               'success' => true,
               'message' => 'Has abandonado la comunidad exitosamente'
           ]);

       } catch (\Exception $e) {
           Log::error('Error al abandonar la comunidad: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al abandonar la comunidad',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }

   public function toggleAdmin(Community $community, Request $request)
   {
       try {
           $this->authorize('manageMembers', $community);

           $userId = $request->user_id;

           if ($community->owner_id === $userId) {
               return response()->json([
                   'success' => false,
                   'message' => 'No se puede modificar el rol del propietario'
               ], 400);
           }

           $isCurrentlyAdmin = $community->admins->contains($userId);

           $community->members()->updateExistingPivot($userId, [
               'is_admin' => !$isCurrentlyAdmin
           ]);

           return response()->json([
               'success' => true,
               'message' => 'Rol de administrador actualizado exitosamente'
           ]);

       } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
           return response()->json([
               'success' => false,
               'message' => 'No tienes permiso para gestionar miembros'
           ], 403);
       } catch (\Exception $e) {
           Log::error('Error al cambiar rol de admin: ' . $e->getMessage());
           return response()->json([
               'success' => false,
               'message' => 'Error al actualizar el rol',
               'error' => config('app.debug') ? $e->getMessage() : null
           ], 500);
       }
   }
}
