<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'image_path',
        'user_id',
        'community_id',
        'is_published',
        'published_at'
    ];

    protected $appends = [
        'comments_count'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relaciones
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(NewsReaction::class);
    }

    // Métodos para reacciones
    public function getReactionCount($emojiType): int
    {
        return $this->reactions()
            ->where('emoji_type', $emojiType)
            ->count();
    }

    public function getReactionsSummary(): array
    {
        return $this->reactions()
            ->select('emoji_type', DB::raw('COUNT(*) as total'))
            ->groupBy('emoji_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->emoji_type => $item->total];
            })
            ->toArray();
    }

    public function hasUserReaction($userId, $emojiType): bool
    {
        return $this->reactions()
            ->where('user_id', $userId)
            ->where('emoji_type', $emojiType)
            ->exists();
    }

    // Resto de los métodos...
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUnpublished($query)
    {
        return $query->where('is_published', false);
    }

    public function scopeForCommunity($query, $communityId)
    {
        return $query->where('community_id', $communityId);
    }

    public function publish()
    {
        $this->update([
            'is_published' => true,
            'published_at' => now()
        ]);
    }

    public function unpublish()
    {
        $this->update([
            'is_published' => false,
            'published_at' => null
        ]);
    }

    public function getCommentsCountAttribute(): int
    {
        return $this->comments()->count();
    }

}
