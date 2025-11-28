<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Post;
use App\Http\Requests\FormPostRequest;

class BlogController extends Controller
{
    public function index(): View {
        // paginate => méthode de pagination automatique
            // $postPaginate = Post::paginate(1, ["id", "title"]);
        
        // Query builder
        // Récupère tous les articles avec un id supérieur a 0

            // $postQueryBuilder = Post::where("id", '>', 0)->get();

        // Update d'un article
            // $postFind = Post::find(1);
            // $postFind->title = "Nouveau titre !";
            // $postFind->save();

        // Suppression d'un article
            // $postFind->delete();

        // Création d'un article
            // $post = Post::create([
            //     "title" => "Article n°3 création via Laravel",
            //     "slug" => "article-laravel",
            //     "content" => "Nouveau contenu cool"
            // ]);
        
        // Modification d'article(s) wia un query builder
            // $post = Post::where("id", ">", 0)->update([
            //     "title" => "Article n°3 création via Laravel",
            //     "slug" => "article-laravel",
            //     "content" => "Nouveau contenu cool"
            // ]);

        $posts = Post::all();
        return view("blog.index",  ["posts" => $posts]);
    }

    public function show(string $slug, Post $post): RedirectRespose | View
    {
        if ($post->slug !== $slug) {
            return to_route('blog.show', ['slug' => $post->slug, 'id' => $post->id]);
        }
        return view("blog.show", ["post" => $post]);

        // return [
        //     "slug" => $slug,
        //     'id' => $id,
        //     // Récupère le paramètre "name" dans l'URL et s'il n'y est pas, une valeur pas défaut est mise
        //     'name' => $request->input("name", "Inconnu"),
        // ];
    }

    public function create() {
        $post = new Post();
        return view("blog.create", [
            "post" => $post
        ]);
    }

    public function store(FormPostRequest $request) {
        $post = Post::create($request->validated());
        return redirect()->route("blog.show", ["slug" => $post->slug, "post" => $post->id])->with("success", 'Article a bien été ajouté !');
    }

    public function edit(Post $post) {
        return view("blog.edit", [
            "post" => $post
        ]);
    }

    public function update(Post $post, FormPostRequest $request) {
        $post->update($request->validated());
        return redirect()->route("blog.show", ["slug" => $post->slug, "post" => $post->id])->with("success", 'Article a bien été modifié !');
    }

    public function delete(Post $post) {
        $post->delete();
        return redirect()->route("blog.index")->with("success", 'L\'article '.$post->title.' ('.$post->slug.') a bien été supprimé !');
    }
}
