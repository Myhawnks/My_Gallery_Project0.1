<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $articles = Article::query()
        ->when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%"); // Bisa dihapus kalau hanya title
        })
        ->latest()
        ->paginate(8)
        ->appends(['search' => $search]); // supaya pagination tetap bawa kata kunci

    return view('pages.articles.gallery', compact('articles'));
}


    public function create() 
    {
        return view('pages.articles.create');
    }

    public function store(Request $request) 
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) 
            {
                $imageName = time().'.'.$request->image->extension();
                $request->image->move(public_path('image'), $imageName);
            }
        $article = new Article();
        $article->title = $request->title; 
        $article->content = $request->content;
        $article->image = $imageName;
        $article->slug = \Str::slug($request->title);
        $article->user_id = auth()->id();
        $article->save();
        return redirect()->route('pages.articles.gallery')->with('success', 'Postingan Berhasil di Tambahkan.');
    }

    public function show(Article $article) 
    {
        return view('pages.articles.show', compact('article'));
    }

    public function edit(Article $article) 
    {
        return view('pages.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article) 
    {
        $request->validate([
             'title' => 'required',
            'content' => 'required',
        ]);
        if ($request->hasFile('image')) 
        {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('image'), $imageName);
            $article->image = $imageName;
        }
        $article->title = $request->title;
        $article->content = $request->content;
        $article->slug = \Str::slug($request->title);
        $article->save();
        return redirect()->route('pages.articles.gallery')->with('success', 'Article updated successfully');
    }

    public function destroy(Article $article) 
    {
        if($article->image) {
            unlink(public_path('image/'.$article->image));
        }
        
        $article->delete();
        return redirect()->route('pages.articles.gallery')->with('success', 'Articles deleted successfully');
    }
}

