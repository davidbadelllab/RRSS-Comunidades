<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'content',      // Contenido del comentario (texto enriquecido)
        'user_id',      // ID del usuario que hizo el comentario
        'news_id',      // ID de la noticia asociada al comentario
    ];

    /**
     * Obtener el usuario que hizo el comentario.
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtener la noticia asociada al comentario.
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    /**
     * Obtener los usuarios mencionados en el comentario.
     */
    public function mentions()
    {
        return $this->belongsToMany(User::class, 'comment_mentions', 'comment_id', 'user_id');
    }
}
