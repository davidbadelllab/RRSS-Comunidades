<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommunityController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        return Inertia::render('Communities/Index', [
            'communities' => Community::with('owner')
                ->withCount('members')
                ->paginate(10),
            'userCommunities' => Auth::user()->communities()->pluck('communities.id')
        ]);
    }

    public function create()
    {
        return Inertia::render('Communities/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:communities'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:1024']
        ]);

        $community = Community::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'owner_id' => Auth::id()
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('community-logos', 'public');
            $community->update(['logo_path' => $path]);
        }

        // Add creator as admin member
        $community->members()->attach(Auth::id(), ['is_admin' => true]);

        return redirect()->route('communities.show', $community);
    }

    public function show(Community $community)
    {
        $community->load(['owner', 'members']);

        return Inertia::render('Communities/Show', [
            'community' => $community,
            'isMember' => $community->members->contains(Auth::id()),
            'isAdmin' => $community->admins->contains(Auth::id()),
            'isOwner' => $community->owner_id === Auth::id()
        ]);
    }

    public function edit(Community $community)
    {
        $this->authorize('update', $community);

        return Inertia::render('Communities/Edit', [
            'community' => $community
        ]);
    }

    public function update(Request $request, Community $community)
    {
        $this->authorize('update', $community);

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:communities,name,' . $community->id],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:1024']
        ]);

        $community->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('community-logos', 'public');
            $community->update(['logo_path' => $path]);
        }

        return redirect()->route('communities.show', $community);
    }

    public function destroy(Community $community)
    {
        $this->authorize('delete', $community);

        $community->delete();

        return redirect()->route('communities.index');
    }

    public function join(Community $community)
    {
        if (!$community->members->contains(Auth::id())) {
            $community->members()->attach(Auth::id());
        }

        return back();
    }

    public function leave(Community $community)
    {
        if ($community->owner_id !== Auth::id()) {
            $community->members()->detach(Auth::id());
        }

        return back();
    }

    public function toggleAdmin(Community $community, Request $request)
    {
        $this->authorize('manageMembers', $community);

        $userId = $request->user_id;

        if ($community->owner_id !== $userId) {
            $isCurrentlyAdmin = $community->admins->contains($userId);

            $community->members()->updateExistingPivot($userId, [
                'is_admin' => !$isCurrentlyAdmin
            ]);
        }

        return back();
    }
}
