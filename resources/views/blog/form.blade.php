@extends('base')
@section('title', "Création d'un article")
@section('content')
<h1>
    @if ($post->id)
        Modifier l'article : {{ $post->title }}
    @else
        Crétation d'un article
    @endif
</h1>
<form action="" method="post">
    @csrf
    <div>
        <input type="text" name="title" value="{{old('title', $post->title)}}">
        @error('title')
            {{ $message }}
        @enderror
    </div>

    <div>
        <textarea name="content" cols="30" rows="10">{{old('content', $post->content)}}</textarea>
        @error('content')
            {{ $message }}
        @enderror
    </div>
    <div>
        <label for="slug">Slug:</label>
        <input type="text" name="slug" id="slug" value="{{old('slug', $post->slug)}}">
        @error('slug')
            {{ $message }}
        @enderror
    </div>
    <button>
        @if ($post->id)
            Modifier
        @else
            Enregistrer
        @endif
    </button>
</form>

@endsection