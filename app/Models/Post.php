<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Propriété qui permet de définir les champs qu'on peut remplir dans le model
    // Sinon si cette protected fillable n'est pas => création d'un post via PHP impossible
    protected $fillable = [
        "title",
        "slug",
        "content"
    ];

    // Liste des champs qui ne sont pas possible de remplir (ban list)
    protected $guarded = [
        "id"
    ];
}
