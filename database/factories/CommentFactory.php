<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => fake()->paragraph(),
            'user_id' => User::factory(),
            'news_id' => News::factory(),
        ];
    }

    /**
     * Configure the comment to be authored by a specific user.
     */
    public function authoredBy(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }

    /**
     * Configure the comment to belong to a specific news.
     */
    public function forNews(News $news): static
    {
        return $this->state(fn (array $attributes) => [
            'news_id' => $news->id,
        ]);
    }

    /**
     * Configure the comment with mentions.
     */
    public function withMention(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'content' => $attributes['content'] . ' @' . $user->username,
        ]);
    }
}
