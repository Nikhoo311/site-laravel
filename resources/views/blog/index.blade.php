@extends('base')
@section('title', "Accueil du blog !")

@section('content')
    <h1>Ceci est mon blog</h1>

    <a class="btn" href="{{ route('blog.create') }}">Créer un nouvel article</a>
    <p>Liste des Articles:</p>
    <ul>
        @forelse ($posts as $post)
            <li>
                <div>
                    <p>Titre: {{ $post->title }}</p>
                    <p>Slug: {{ $post->slug }}</p>
                    <p>Contenu: {{ $post->content }}</p>
                    <p>ID: {{ $post->id }}</p>
                    <a class="btn" href="{{ route('blog.show', ['slug' => $post->slug, 'post' => $post->id]) }}">Lire l'article</a>
                    <a class="btn_suppr" href="{{ route('blog.delete', ['post' => $post->id]) }}">Supprimer</a>
                </div>
            </li>
        @empty
            <li>Pas de posts disponibles !</li>
        @endforelse
    </ul>
@endsection