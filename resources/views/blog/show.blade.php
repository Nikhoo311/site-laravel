@extends('base')
@section('title', $post->title)
@section('content')
    <h1>{{$post->title}}</h1>
    <a class="btn" href="{{ route('blog.edit', ['post' => $post->id]) }}">Modifier l'article</a>
    <a class="btn_suppr" href="{{ route('blog.delete', ['post' => $post->id]) }}">Supprimer</a>
    <p>{{$post->content}}</p>
    <p>Slug : {{$post->slug}}</p>
@endsection