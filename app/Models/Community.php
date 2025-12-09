<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo_path',
        'owner_id'
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->select('users.*')
                    ->withPivot('is_admin')
                    ->withTimestamps();
    }

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->select('users.*')
                    ->wherePivot('is_admin', true)
                    ->withTimestamps();
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    public function reactions(): HasManyThrough
    {
        return $this->hasManyThrough(NewsReaction::class, News::class);
    }
}
