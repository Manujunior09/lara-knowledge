<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Str;
 
class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;
 
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'image_path',
        'is_published',
    ];
 
    // Relation: un article appartient à un utilisateur (auteur)
    // $article->user: on récupère l'utilisateur (auteur) de l'article
    // $article->user(): on récupère la relation entre l'article et l'utilisateur
    // et avec la relation on peut faire des requêtes plus complexes
    // par exemple récupérer tous les articles d'un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        // Avant de créer un article, on génère automatiquement le slug à partir du titre
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }
    // Utilisation du slug pour la route au lieu de l'id
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
 