<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsReactionsTable extends Migration
{
    public function up()
    {
        Schema::create('news_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('emoji_type'); // Para almacenar el tipo de emoji (👍, ❤️, 😆, etc.)
            $table->integer('emoji_count')->default(1); // Por si quieres permitir múltiples del mismo tipo
            $table->timestamps(); // created_at y updated_at para saber cuándo se puso

            // Índice único para evitar duplicados del mismo emoji por el mismo usuario en la misma noticia
            $table->unique(['news_id', 'user_id', 'emoji_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('news_reactions');
    }
}
