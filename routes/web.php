<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Controllers\BlogController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Mise en place d'un préfix pour les routes qui sont du même "type", ici /blog
// ça évite de répéter "/blog/[....]" au début de chaque routes + possibilité de changer le préfix des routes plus facilement
Route::prefix("/blog")->name("blog.")->controller(BlogController::class)->group(function() {
    Route::get('/', 'index')->name("index");

    Route::get("/new", 'create')->name("create");
    Route::post("/new", "store");

    Route::get("/{post}/edit", "edit")->name("edit");
    Route::post('/{post}/edit', "update");

    Route::get("/{post}/delete", "delete")->name("delete");

    Route::get('/{slug}-{post}', 'show')->where([
        'post' => '[0-9]+',
        'slug' => '[a-z0-9\-]+'
    ])->name("show");
    
});

